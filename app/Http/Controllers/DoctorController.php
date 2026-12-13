<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\MedicalRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DoctorController extends Controller
{
    // 1. Show Doctor Dashboard (Daily Token Queue, Live Controls & Recent Prescriptions)
    public function dashboard(Request $request)
    {
        $user = auth()->user();
        $doctor = $user->doctor;

        if (!$doctor) {
            return redirect('/')->with('error', 'Doctor profile not found.');
        }

        // Load doctor's hospitals, schedules, and average patient rating
        $doctor->load([
            'department',
            'hospitals',
            'schedules' => function ($q) {
                $q->where('is_active', true)->with('hospital');
            }
        ])->loadAvg('reviews', 'rating')->loadCount('reviews');

        // Filter queue by date (defaults to today) and optional hospital
        $selectedDate = $request->input('date', date('Y-m-d'));
        $selectedHospitalId = $request->input('hospital_id');

        $queueQuery = Appointment::with(['patient.user', 'hospital', 'medicalRecord'])
            ->where('doctor_id', $doctor->id)
            ->whereDate('appointment_date', $selectedDate)
            ->orderBy('token_number', 'asc');

        if ($selectedHospitalId) {
            $queueQuery->where('hospital_id', $selectedHospitalId);
        }

        $appointments = $queueQuery->get();

        // Find the patient currently in the consultation room ('serving')
        $currentlyServing = $appointments->firstWhere('status', 'serving');

        // Find the next waiting patient ('booked')
        $nextInQueue = $appointments->firstWhere('status', 'booked');

        // Queue summary counts for the selected date
        $stats = [
            'total' => $appointments->where('status', '!=', 'cancelled')->count(),
            'waiting' => $appointments->where('status', 'booked')->count(),
            'completed' => $appointments->where('status', 'completed')->count(),
            'missed' => $appointments->where('status', 'missed')->count(),
        ];

        // Recent medical records written by this doctor
        $recentRecords = MedicalRecord::with(['patient.user', 'appointment.hospital'])
            ->where('doctor_id', $doctor->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('doctor-dashboard', compact(
            'user',
            'doctor',
            'selectedDate',
            'selectedHospitalId',
            'appointments',
            'currentlyServing',
            'nextInQueue',
            'stats',
            'recentRecords'
        ));
    }

    // 2. Call Patient Token into Room (Set Status = 'serving')
    public function startServing($id)
    {
        $doctor = auth()->user()->doctor;

        $appointment = Appointment::where('doctor_id', $doctor->id)->findOrFail($id);

        if (!in_array($appointment->status, ['booked', 'missed'])) {
            return back()->with('error', 'Only waiting or missed tokens can be called into the room.');
        }

        // Prevent two tokens from being marked 'serving' at the same time in the same OPD
        $alreadyServing = Appointment::where('doctor_id', $doctor->id)
            ->where('hospital_id', $appointment->hospital_id)
            ->whereDate('appointment_date', $appointment->appointment_date)
            ->where('status', 'serving')
            ->where('id', '!=', $appointment->id)
            ->first();

        if ($alreadyServing) {
            return back()->with(
                'error',
                'Token #' . $alreadyServing->token_number . ' is currently in the room. Please complete or mark it missed first.'
            );
        }

        $appointment->update([
            'status' => 'serving',
        ]);

        return back()->with('success', 'Now serving Token #' . $appointment->token_number . ' (' . $appointment->patient->user->name . ').');
    }

    // 3. Mark Patient Token as Missed (Patient did not arrive when called)
    public function markMissed($id)
    {
        $doctor = auth()->user()->doctor;

        $appointment = Appointment::where('doctor_id', $doctor->id)->findOrFail($id);

        if (!in_array($appointment->status, ['booked', 'serving'])) {
            return back()->with('error', 'This appointment cannot be marked as missed.');
        }

        $appointment->update([
            'status' => 'missed',
        ]);

        return back()->with('success', 'Token #' . $appointment->token_number . ' has been marked as missed.');
    }

    // 4. Complete Consultation & Save Digital Prescription
    public function completeConsultation(Request $request, $id)
    {
        $validated = $request->validate([
            'diagnosis' => ['required', 'string', 'max:500'],
            'prescription' => ['required', 'string', 'max:3000'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'next_visit_date' => ['nullable', 'date', 'after_or_equal:today'],
        ]);

        $doctor = auth()->user()->doctor;

        $appointment = Appointment::where('doctor_id', $doctor->id)->findOrFail($id);

        if (!in_array($appointment->status, ['booked', 'serving'])) {
            return back()->with('error', 'Only active appointments can be completed.');
        }

        // Save medical record and mark appointment completed together
        DB::transaction(function () use ($appointment, $doctor, $validated) {
            MedicalRecord::updateOrCreate(
                ['appointment_id' => $appointment->id],
                [
                    'patient_id' => $appointment->patient_id,
                    'doctor_id' => $doctor->id,
                    'diagnosis' => $validated['diagnosis'],
                    'prescription' => $validated['prescription'],
                    'notes' => $validated['notes'] ?? null,
                    'next_visit_date' => $validated['next_visit_date'] ?? null,
                ]
            );

            $appointment->update([
                'status' => 'completed',
            ]);
        });

        return back()->with(
            'success',
            'Consultation completed and prescription saved for Token #' . $appointment->token_number . '!'
        );
    }

    // 5. Update Doctor Profile & Bio
    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'qualification' => ['required', 'string', 'max:255'],
            'experience_years' => ['required', 'integer', 'min:0', 'max:60'],
            'phone' => ['nullable', 'string', 'max:30'],
            'bio' => ['nullable', 'string', 'max:1000'],
        ]);

        $doctor = auth()->user()->doctor;
        $doctor->update($validated);

        return back()->with('success', 'Doctor profile updated successfully.');
    }
}