<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Hospital;
use App\Models\Schedule;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    // 1. Show the Appointment Booking Form
    public function create(Request $request)
    {
        // Load active hospitals along with their active doctors and weekly schedules
        $hospitals = Hospital::where('is_active', true)
            ->with([
                'doctors' => function ($q) {
                    $q->where('doctors.is_active', true)
                      ->wherePivot('is_active', true)
                      ->with([
                          'user',
                          'schedules' => function ($sq) {
                              $sq->where('is_active', true);
                          }
                      ]);
                }
            ])
            ->orderBy('name')
            ->get();

        $selectedHospitalId = $request->query('hospital_id');
        $selectedDoctorId = $request->query('doctor_id');

        // If only doctor_id was passed in URL, pre-select their first hospital
        if ($selectedDoctorId && !$selectedHospitalId) {
            $doc = Doctor::with('hospitals')->find($selectedDoctorId);
            if ($doc && $doc->hospitals->count() > 0) {
                $selectedHospitalId = $doc->hospitals->first()->id;
            }
        }

        return view('book-appointment', compact(
            'hospitals',
            'selectedHospitalId',
            'selectedDoctorId'
        ));
    }

    // 2. Validate Schedule, Generate Token Number & Save Appointment
    public function store(Request $request)
    {
        $validated = $request->validate([
            'hospital_id' => ['required', 'exists:hospitals,id'],
            'doctor_id' => ['required', 'exists:doctors,id'],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'symptoms' => ['nullable', 'string', 'max:1000'],
        ]);

        $patient = auth()->user()->patient;
        if (!$patient) {
            return redirect('/')->with('error', 'Patient profile not found.');
        }

        $hospitalId = (int) $validated['hospital_id'];
        $doctorId = (int) $validated['doctor_id'];
        $appointmentDate = $validated['appointment_date'];

        // Verify the doctor actively practices at the selected hospital
        $doctor = Doctor::where('is_active', true)
            ->whereHas('hospitals', function ($q) use ($hospitalId) {
                $q->where('hospitals.id', $hospitalId)
                  ->where('hospitals.is_active', true)
                  ->where('doctor_hospital.is_active', true);
            })
            ->first();

        if (!$doctor) {
            return back()->withInput()->with('error', 'The selected doctor is not available at this hospital.');
        }

        // Check if the doctor has an OPD schedule on the chosen day of the week (e.g., Monday)
        $dayOfWeek = Carbon::parse($appointmentDate)->format('l');

        $schedule = Schedule::where('doctor_id', $doctorId)
            ->where('hospital_id', $hospitalId)
            ->where('day_of_week', $dayOfWeek)
            ->where('is_active', true)
            ->first();

        if (!$schedule) {
            $availableDays = Schedule::where('doctor_id', $doctorId)
                ->where('hospital_id', $hospitalId)
                ->where('is_active', true)
                ->pluck('day_of_week')
                ->implode(', ');

            $daysText = $availableDays ?: 'no days currently scheduled';

            return back()->withInput()->with(
                'error',
                "Dr. {$doctor->user->name} is not available on {$dayOfWeek} at this hospital. Available days: {$daysText}."
            );
        }

        // Prevent the same patient from booking duplicate active tokens for the same doctor & date
        $alreadyBooked = Appointment::where('patient_id', $patient->id)
            ->where('doctor_id', $doctorId)
            ->where('hospital_id', $hospitalId)
            ->whereDate('appointment_date', $appointmentDate)
            ->whereIn('status', ['booked', 'serving'])
            ->exists();

        if ($alreadyBooked) {
            return back()->withInput()->with(
                'error',
                'You already have an active token booked with this doctor on the selected date.'
            );
        }

        // Lock rows inside a transaction so two patients never get the same token number
        $result = DB::transaction(function () use ($patient, $doctorId, $hospitalId, $appointmentDate, $schedule, $validated) {
            $maxToken = Appointment::where('doctor_id', $doctorId)
                ->where('hospital_id', $hospitalId)
                ->whereDate('appointment_date', $appointmentDate)
                ->lockForUpdate()
                ->max('token_number');

            $nextToken = ($maxToken ?? 0) + 1;

            // Calculate estimated time: OPD start_time + (token_number - 1) * 15 minutes
            $startTime = Carbon::parse($schedule->start_time);
            $endTime = Carbon::parse($schedule->end_time);
            $estimatedTime = $startTime->copy()->addMinutes(($nextToken - 1) * 15);

            // Check if all 15-minute slots before the doctor's OPD closing time are full
            if ($estimatedTime->gte($endTime)) {
                return 'FULL';
            }

            return Appointment::create([
                'patient_id' => $patient->id,
                'doctor_id' => $doctorId,
                'hospital_id' => $hospitalId,
                'appointment_date' => $appointmentDate,
                'token_number' => $nextToken,
                'estimated_time' => $estimatedTime->format('H:i:s'),
                'status' => 'booked',
                'symptoms' => $validated['symptoms'] ?? null,
            ]);
        });

        if ($result === 'FULL') {
            return back()->withInput()->with(
                'error',
                'All 15-minute OPD slots for this doctor on the selected date are full. Please pick another date.'
            );
        }

        return redirect('/appointments/' . $result->id . '/slip')
            ->with('success', 'Appointment booked! Your Token Number is #' . $result->token_number . '.');
    }

    // 3. Show Printable Digital Token Slip
    public function showSlip($id)
    {
        $patient = auth()->user()->patient;

        $appointment = Appointment::with(['patient.user', 'doctor.user', 'hospital'])
            ->where('patient_id', $patient->id)
            ->findOrFail($id);

        // Fetch consultation fee from the doctor_hospital pivot table
        $pivotHospital = $appointment->doctor->hospitals()
            ->where('hospitals.id', $appointment->hospital_id)
            ->first();

        $fee = $pivotHospital ? $pivotHospital->pivot->fee : 0;

        return view('token-slip', compact('appointment', 'fee'));
    }
}