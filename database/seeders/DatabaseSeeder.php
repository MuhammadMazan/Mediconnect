<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\ContactMessage;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\Hospital;
use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Models\Review;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // =====================================================
        // 1. CREATE SYSTEM ADMIN ACCOUNT
        // =====================================================
        User::create([
            'name' => 'System Admin',
            'email' => 'admin@mediconnect.pk',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // =====================================================
        // 2. CREATE HOSPITALS (GOVERNMENT & PRIVATE)
        // =====================================================
        $szh = Hospital::create([
            'name' => 'Sheikh Zayed Medical College & Hospital',
            'category' => 'Government',
            'city' => 'Rahim Yar Khan',
            'address' => 'Jail Road, Rahim Yar Khan',
            'phone' => '068-9230161',
            'description' => 'Major tertiary care teaching hospital serving Rahim Yar Khan and surrounding districts.',
            'is_active' => true,
        ]);

        $alShifa = Hospital::create([
            'name' => 'Al-Shifa Medical Complex',
            'category' => 'Private',
            'city' => 'Rahim Yar Khan',
            'address' => 'Hospital Road, Rahim Yar Khan',
            'phone' => '068-5874411',
            'description' => 'Modern private multi-specialty hospital with outpatient clinics and diagnostic labs.',
            'is_active' => true,
        ]);

        $bvh = Hospital::create([
            'name' => 'Bahawal Victoria Hospital',
            'category' => 'Government',
            'city' => 'Bahawalpur',
            'address' => 'Circular Road, Bahawalpur',
            'phone' => '062-9250431',
            'description' => 'Historic public sector teaching hospital providing affordable specialist OPD care.',
            'is_active' => true,
        ]);

        $nishtar = Hospital::create([
            'name' => 'Nishtar Hospital',
            'category' => 'Government',
            'city' => 'Multan',
            'address' => 'Nishtar Road, Multan',
            'phone' => '061-9200231',
            'description' => 'Largest public healthcare facility in South Punjab with specialized departments.',
            'is_active' => true,
        ]);

        $doctorsHosp = Hospital::create([
            'name' => 'Doctors Hospital & Medical Center',
            'category' => 'Private',
            'city' => 'Lahore',
            'address' => '152-G/1 Canal Bank, Johar Town, Lahore',
            'phone' => '042-35302701',
            'description' => 'Leading private healthcare center offering specialist consultations and diagnostics.',
            'is_active' => true,
        ]);

        // =====================================================
        // 3. CREATE DEPARTMENTS FOR EACH HOSPITAL
        // =====================================================
        $deptMedicine = Department::create([
            'hospital_id' => $szh->id,
            'name' => 'General Medicine',
            'description' => 'Diagnosis and treatment of fever, infections, diabetes, and blood pressure.',
            'is_active' => true,
        ]);

        $deptCardioRyk = Department::create([
            'hospital_id' => $alShifa->id,
            'name' => 'Cardiology',
            'description' => 'Heart and blood vessel care, ECG, and hypertension management.',
            'is_active' => true,
        ]);

        $deptPeds = Department::create([
            'hospital_id' => $bvh->id,
            'name' => 'Pediatrics',
            'description' => 'Child healthcare, vaccinations, and pediatric OPD.',
            'is_active' => true,
        ]);

        $deptCardioMultan = Department::create([
            'hospital_id' => $nishtar->id,
            'name' => 'Cardiology',
            'description' => 'Specialized cardiac outpatient department.',
            'is_active' => true,
        ]);

        $deptDerm = Department::create([
            'hospital_id' => $doctorsHosp->id,
            'name' => 'Dermatology',
            'description' => 'Skin, hair, and allergy treatments.',
            'is_active' => true,
        ]);

        // =====================================================
        // 4. CREATE DEMO DOCTOR (AVAILABLE DAILY 9 AM TO 11 PM)
        // =====================================================
        $demoDocUser = User::create([
            'name' => 'Dr. Ahmed Raza',
            'email' => 'doctor@mediconnect.pk',
            'password' => Hash::make('password123'),
            'role' => 'doctor',
            'is_active' => true,
        ]);

        $demoDoctor = Doctor::create([
            'user_id' => $demoDocUser->id,
            'department_id' => $deptMedicine->id,
            'specialty' => 'General Physician',
            'qualification' => 'MBBS, FCPS (Medicine)',
            'experience_years' => 9,
            'phone' => '0300-1112233',
            'bio' => 'Senior General Physician specializing in internal medicine, seasonal fevers, and chronic disease care.',
            'is_active' => true,
        ]);

        // Assign Demo Doctor to Sheikh Zayed Hospital (Fee: Rs. 1000) and Al-Shifa (Fee: Rs. 1500)
        $demoDoctor->hospitals()->attach($szh->id, ['fee' => 1000, 'is_active' => true]);
        $demoDoctor->hospitals()->attach($alShifa->id, ['fee' => 1500, 'is_active' => true]);

        // Set Demo Doctor schedule: DAILY (Monday to Sunday) from 09:00 AM to 11:00 PM
        $allDays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        foreach ($allDays as $day) {
            Schedule::create([
                'doctor_id' => $demoDoctor->id,
                'hospital_id' => $szh->id,
                'day_of_week' => $day,
                'start_time' => '09:00:00',
                'end_time' => '23:00:00',
                'is_active' => true,
            ]);
        }

        // =====================================================
        // 5. CREATE ADDITIONAL DOCTORS IN OTHER CITIES
        // =====================================================
        $doc2User = User::create([
            'name' => 'Dr. Sara Khan',
            'email' => 'sara@mediconnect.pk',
            'password' => Hash::make('password123'),
            'role' => 'doctor',
            'is_active' => true,
        ]);
        $doc2 = Doctor::create([
            'user_id' => $doc2User->id,
            'department_id' => $deptPeds->id,
            'specialty' => 'Pediatrician',
            'qualification' => 'MBBS, DCH, FCPS (Pediatrics)',
            'experience_years' => 7,
            'phone' => '0301-2223344',
            'bio' => 'Child specialist focused on newborn care, nutrition, and childhood infections.',
            'is_active' => true,
        ]);
        $doc2->hospitals()->attach($bvh->id, ['fee' => 800, 'is_active' => true]);
        foreach (['Monday', 'Wednesday', 'Friday'] as $day) {
            Schedule::create([
                'doctor_id' => $doc2->id,
                'hospital_id' => $bvh->id,
                'day_of_week' => $day,
                'start_time' => '10:00:00',
                'end_time' => '15:00:00',
                'is_active' => true,
            ]);
        }

        $doc3User = User::create([
            'name' => 'Dr. Usman Tariq',
            'email' => 'usman@mediconnect.pk',
            'password' => Hash::make('password123'),
            'role' => 'doctor',
            'is_active' => true,
        ]);
        $doc3 = Doctor::create([
            'user_id' => $doc3User->id,
            'department_id' => $deptCardioMultan->id,
            'specialty' => 'Cardiologist',
            'qualification' => 'MBBS, FCPS (Cardiology)',
            'experience_years' => 12,
            'phone' => '0302-3334455',
            'bio' => 'Consultant Cardiologist treating hypertension, chest pain, and heart rhythm disorders.',
            'is_active' => true,
        ]);
        $doc3->hospitals()->attach($nishtar->id, ['fee' => 1200, 'is_active' => true]);
        foreach (['Tuesday', 'Thursday', 'Saturday'] as $day) {
            Schedule::create([
                'doctor_id' => $doc3->id,
                'hospital_id' => $nishtar->id,
                'day_of_week' => $day,
                'start_time' => '14:00:00',
                'end_time' => '20:00:00',
                'is_active' => true,
            ]);
        }

        $doc4User = User::create([
            'name' => 'Dr. Ayesha Malik',
            'email' => 'ayesha@mediconnect.pk',
            'password' => Hash::make('password123'),
            'role' => 'doctor',
            'is_active' => true,
        ]);
        $doc4 = Doctor::create([
            'user_id' => $doc4User->id,
            'department_id' => $deptDerm->id,
            'specialty' => 'Dermatologist',
            'qualification' => 'MBBS, MCPS (Dermatology)',
            'experience_years' => 6,
            'phone' => '0303-4445566',
            'bio' => 'Specialist in clinical dermatology, eczema, acne, and skin allergies.',
            'is_active' => true,
        ]);
        $doc4->hospitals()->attach($doctorsHosp->id, ['fee' => 2500, 'is_active' => true]);
        foreach (['Monday', 'Tuesday', 'Thursday', 'Saturday'] as $day) {
            Schedule::create([
                'doctor_id' => $doc4->id,
                'hospital_id' => $doctorsHosp->id,
                'day_of_week' => $day,
                'start_time' => '11:00:00',
                'end_time' => '18:00:00',
                'is_active' => true,
            ]);
        }

        // =====================================================
        // 6. CREATE DEMO PATIENT ACCOUNT
        // =====================================================
        $patientUser = User::create([
            'name' => 'Ali Hassan',
            'email' => 'patient@mediconnect.pk',
            'password' => Hash::make('password123'),
            'role' => 'patient',
            'is_active' => true,
        ]);

        $demoPatient = Patient::create([
            'user_id' => $patientUser->id,
            'phone' => '0304-5556677',
            'gender' => 'Male',
            'age' => 24,
            'blood_group' => 'B+',
            'city' => 'Rahim Yar Khan',
            'address' => 'Model Town, Rahim Yar Khan',
        ]);

        // =====================================================
        // 7. SAMPLE COMPLETED VISIT, PRESCRIPTION & REVIEW
        // (Today's queue stays completely free so Token #1 is available!)
        // =====================================================
        $pastAppointment = Appointment::create([
            'patient_id' => $demoPatient->id,
            'doctor_id' => $demoDoctor->id,
            'hospital_id' => $szh->id,
            'appointment_date' => now()->subDays(3)->toDateString(),
            'token_number' => 1,
            'estimated_time' => '09:00:00',
            'status' => 'completed',
            'symptoms' => 'Mild fever and sore throat for 2 days',
        ]);

        MedicalRecord::create([
            'appointment_id' => $pastAppointment->id,
            'patient_id' => $demoPatient->id,
            'doctor_id' => $demoDoctor->id,
            'diagnosis' => 'Acute Viral Pharyngitis',
            'prescription' => "1. Tab Panadol 500mg (1+1+1 for 3 days)\n2. Cap Amoxicillin 500mg (1+0+1 for 5 days)\n3. Warm saline gargles twice daily",
            'notes' => 'Drink plenty of fluids and take rest.',
            'next_visit_date' => now()->addDays(7)->toDateString(),
        ]);

        Review::create([
            'appointment_id' => $pastAppointment->id,
            'patient_id' => $demoPatient->id,
            'doctor_id' => $demoDoctor->id,
            'rating' => 5,
            'comment' => 'Very polite doctor and clear prescription. Token system saved a lot of waiting time.',
        ]);

        // =====================================================
        // 8. SAMPLE CONTACT MESSAGE FOR ADMIN
        // =====================================================
        ContactMessage::create([
            'name' => 'Bilal Ahmed',
            'email' => 'bilal@example.com',
            'subject' => 'OPD Timing Inquiry',
            'message' => 'Are evening OPD tokens available on weekends at Sheikh Zayed Hospital?',
            'is_read' => false,
        ]);
    }
}