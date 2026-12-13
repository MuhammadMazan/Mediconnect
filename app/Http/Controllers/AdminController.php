<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\ContactMessage;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\Hospital;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // 1. Show Full Admin Dashboard
    public function dashboard()
    {
        // System-wide summary statistics
        $stats = [
            'hospitals' => Hospital::count(),
            'doctors' => Doctor::count(),
            'patients' => User::where('role', 'patient')->count(),
            'appointments' => Appointment::count(),
            'unread_messages' => ContactMessage::where('is_read', false)->count(),
        ];

        // Load hospitals with their departments and doctors
        $hospitals = Hospital::with(['departments', 'doctors'])
            ->orderBy('name')
            ->get();

        // Load departments with hospital names
        $departments = Department::with('hospital')
            ->orderBy('name')
            ->get();

        // Load doctors with login account, department, hospitals, and schedules
        $doctors = Doctor::with(['user', 'department.hospital', 'hospitals', 'schedules.hospital'])
            ->get();

        // Load all OPD schedules
        $schedules = Schedule::with(['doctor.user', 'hospital'])
            ->orderBy('doctor_id')
            ->get();

        // Load all user accounts (Admin, Doctors, Patients)
        $users = User::orderBy('role')
            ->orderBy('name')
            ->get();

        // Load latest 15 appointments across all hospitals
        $recentAppointments = Appointment::with(['patient.user', 'doctor.user', 'hospital'])
            ->orderBy('appointment_date', 'desc')
            ->orderBy('token_number', 'asc')
            ->take(15)
            ->get();

        // Load Contact Us inbox messages (unread first)
        $messages = ContactMessage::orderBy('is_read', 'asc')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin-dashboard', compact(
            'stats',
            'hospitals',
            'departments',
            'doctors',
            'schedules',
            'users',
            'recentAppointments',
            'messages'
        ));
    }

    // 2. Add a New Hospital
    public function storeHospital(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:Government,Private'],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        Hospital::create([
            'name' => $validated['name'],
            'category' => $validated['category'],
            'city' => $validated['city'],
            'address' => $validated['address'],
            'phone' => $validated['phone'] ?? null,
            'description' => $validated['description'] ?? null,
            'is_active' => true,
        ]);

        return back()->with('success', 'Hospital "' . $validated['name'] . '" added successfully.');
    }

    // 3. Activate or Deactivate a Hospital
    public function toggleHospital($id)
    {
        $hospital = Hospital::findOrFail($id);
        $hospital->update([
            'is_active' => !$hospital->is_active,
        ]);

        $statusText = $hospital->is_active ? 'activated' : 'deactivated';

        return back()->with('success', 'Hospital "' . $hospital->name . '" has been ' . $statusText . '.');
    }

    // 4. Add a New Department to a Hospital
    public function storeDepartment(Request $request)
    {
        $validated = $request->validate([
            'hospital_id' => ['required', 'exists:hospitals,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        Department::create([
            'hospital_id' => $validated['hospital_id'],
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'is_active' => true,
        ]);

        return back()->with('success', 'Department "' . $validated['name'] . '" added successfully.');
    }

    // 5. Register a New Doctor Account & Assign to Initial Hospital
    public function storeDoctor(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'hospital_id' => ['required', 'exists:hospitals,id'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'specialty' => ['required', 'string', 'max:100'],
            'qualification' => ['required', 'string', 'max:255'],
            'experience_years' => ['required', 'integer', 'min:0', 'max:60'],
            'fee' => ['required', 'numeric', 'min:0', 'max:50000'],
            'phone' => ['nullable', 'string', 'max:30'],
            'bio' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($validated) {
            $newUser = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'doctor',
                'is_active' => true,
            ]);

            $newDoctor = Doctor::create([
                'user_id' => $newUser->id,
                'department_id' => $validated['department_id'] ?? null,
                'specialty' => $validated['specialty'],
                'qualification' => $validated['qualification'],
                'experience_years' => $validated['experience_years'],
                'phone' => $validated['phone'] ?? null,
                'bio' => $validated['bio'] ?? null,
                'is_active' => true,
            ]);

            // Link doctor to their initial hospital with consultation fee
            $newDoctor->hospitals()->attach($validated['hospital_id'], [
                'fee' => $validated['fee'],
                'is_active' => true,
            ]);
        });

        return back()->with('success', 'Doctor account created for ' . $validated['name'] . '.');
    }

    // 6. Assign an Existing Doctor to Another Hospital (or Update Fee)
    public function assignDoctorHospital(Request $request)
    {
        $validated = $request->validate([
            'doctor_id' => ['required', 'exists:doctors,id'],
            'hospital_id' => ['required', 'exists:hospitals,id'],
            'fee' => ['required', 'numeric', 'min:0', 'max:50000'],
        ]);

        $doctor = Doctor::findOrFail($validated['doctor_id']);

        $doctor->hospitals()->syncWithoutDetaching([
            $validated['hospital_id'] => [
                'fee' => $validated['fee'],
                'is_active' => true,
            ],
        ]);

        return back()->with('success', 'Hospital assignment and consultation fee saved for ' . $doctor->user->name . '.');
    }

    // 7. Add or Update a Doctor's Weekly OPD Schedule
    public function storeSchedule(Request $request)
    {
        $validated = $request->validate([
            'doctor_id' => ['required', 'exists:doctors,id'],
            'hospital_id' => ['required', 'exists:hospitals,id'],
            'day_of_week' => ['required', 'in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
        ]);

        $doctor = Doctor::findOrFail($validated['doctor_id']);

        // Make sure the doctor is already assigned to the chosen hospital
        $isAssigned = $doctor->hospitals()->where('hospitals.id', $validated['hospital_id'])->exists();
        if (!$isAssigned) {
            return back()->with('error', 'Please assign ' . $doctor->user->name . ' to that hospital first before adding an OPD schedule.');
        }

        Schedule::updateOrCreate(
            [
                'doctor_id' => $validated['doctor_id'],
                'hospital_id' => $validated['hospital_id'],
                'day_of_week' => $validated['day_of_week'],
            ],
            [
                'start_time' => $validated['start_time'] . ':00',
                'end_time' => $validated['end_time'] . ':00',
                'is_active' => true,
            ]
        );

        return back()->with('success', 'OPD schedule saved for ' . $doctor->user->name . ' on ' . $validated['day_of_week'] . '.');
    }

    // 8. Delete an OPD Schedule Slot
    public function deleteSchedule($id)
    {
        $schedule = Schedule::findOrFail($id);
        $schedule->delete();

        return back()->with('success', 'Schedule slot removed.');
    }

    // 9. Activate or Deactivate Any User Account
    public function toggleUserStatus($id)
    {
        $targetUser = User::findOrFail($id);

        if ($targetUser->id === auth()->id()) {
            return back()->with('error', 'You cannot deactivate your own Admin account.');
        }

        $targetUser->update([
            'is_active' => !$targetUser->is_active,
        ]);

        $statusText = $targetUser->is_active ? 'activated' : 'deactivated';

        return back()->with('success', 'Account for ' . $targetUser->name . ' (' . $targetUser->role . ') has been ' . $statusText . '.');
    }

    // 10. Mark Contact Us Message as Read
    public function markMessageRead($id)
    {
        $message = ContactMessage::findOrFail($id);
        $message->update([
            'is_read' => true,
        ]);

        return back()->with('success', 'Message marked as read.');
    }
}