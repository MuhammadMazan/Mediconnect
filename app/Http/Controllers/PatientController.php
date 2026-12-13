<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\MedicalRecord;
use App\Models\Review;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    // 1. Show Patient Dashboard (Upcoming Tokens, Live Queue, Past Visits & Prescriptions)
    public function dashboard()
    {
        $user = auth()->user();
        $patient = $user->patient;

        // Upcoming / Active Appointments (booked or currently serving)
        $upcomingAppointments = Appointment::with(['doctor.user', 'hospital'])
            ->where('patient_id', $patient->id)
            ->whereIn('status', ['booked', 'serving'])
            ->orderBy('appointment_date', 'asc')
            ->orderBy('token_number', 'asc')
            ->get();

        // Attach live "Now Serving" token info for each upcoming appointment
        foreach ($upcomingAppointments as $appt) {
            $servingAppt = Appointment::where('doctor_id', $appt->doctor_id)
                ->where('hospital_id', $appt->hospital_id)
                ->whereDate('appointment_date', $appt->appointment_date)
                ->where('status', 'serving')
                ->first();

            if ($servingAppt) {
                $appt->live_status = 'Token #' . $servingAppt->token_number . ' (In Room)';
            } else {
                $lastCompleted = Appointment::where('doctor_id', $appt->doctor_id)
                    ->where('hospital_id', $appt->hospital_id)
                    ->whereDate('appointment_date', $appt->appointment_date)
                    ->where('status', 'completed')
                    ->max('token_number');

                if ($lastCompleted) {
                    $appt->live_status = 'Token #' . $lastCompleted . ' completed (Next: #' . ($lastCompleted + 1) . ')';
                } else {
                    $appt->live_status = 'OPD queue not started yet';
                }
            }
        }

        // Past Appointments (completed, missed, or cancelled)
        $pastAppointments = Appointment::with(['doctor.user', 'hospital', 'medicalRecord', 'review'])
            ->where('patient_id', $patient->id)
            ->whereIn('status', ['completed', 'missed', 'cancelled'])
            ->orderBy('appointment_date', 'desc')
            ->orderBy('token_number', 'desc')
            ->get();

        // All Medical Records & Prescriptions for this patient
        $medicalRecords = MedicalRecord::with(['doctor.user', 'appointment.hospital'])
            ->where('patient_id', $patient->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('patient-dashboard', compact(
            'user',
            'patient',
            'upcomingAppointments',
            'pastAppointments',
            'medicalRecords'
        ));
    }

    // 2. Cancel an Active Booked Appointment
    public function cancelAppointment($id)
    {
        $patient = auth()->user()->patient;

        $appointment = Appointment::where('patient_id', $patient->id)->findOrFail($id);

        if ($appointment->status !== 'booked') {
            return back()->with('error', 'Only appointments with "booked" status can be cancelled.');
        }

        $appointment->update([
            'status' => 'cancelled',
        ]);

        return back()->with('success', 'Appointment Token #' . $appointment->token_number . ' has been cancelled.');
    }

    // 3. Submit a 1-to-5 Star Rating & Review after a Completed Appointment
    public function storeReview(Request $request, $appointmentId)
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $patient = auth()->user()->patient;

        $appointment = Appointment::with('review')
            ->where('patient_id', $patient->id)
            ->findOrFail($appointmentId);

        if ($appointment->status !== 'completed') {
            return back()->with('error', 'You can only rate a doctor after your appointment is completed.');
        }

        if ($appointment->review) {
            return back()->with('error', 'You have already submitted a review for this visit.');
        }

        Review::create([
            'appointment_id' => $appointment->id,
            'patient_id' => $patient->id,
            'doctor_id' => $appointment->doctor_id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
        ]);

        return back()->with('success', 'Thank you! Your doctor rating has been submitted.');
    }

    // 4. Update Patient Profile Details
    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'gender' => ['required', 'in:Male,Female,Other'],
            'age' => ['required', 'integer', 'min:1', 'max:120'],
            'blood_group' => ['nullable', 'string', 'max:10'],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        $user = auth()->user();
        $user->update([
            'name' => $validated['name'],
        ]);

        $user->patient->update([
            'phone' => $validated['phone'],
            'gender' => $validated['gender'],
            'age' => $validated['age'],
            'blood_group' => $validated['blood_group'] ?? null,
            'city' => $validated['city'],
            'address' => $validated['address'] ?? null,
        ]);

        return back()->with('success', 'Your patient profile has been updated.');
    }
}