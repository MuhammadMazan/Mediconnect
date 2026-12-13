<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Doctor;
use App\Models\Hospital;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    // 1. Home Page: Show up to 4 active featured hospitals
    public function home()
    {
        $featuredHospitals = Hospital::where('is_active', true)
            ->with(['departments' => function ($query) {
                $query->where('is_active', true);
            }])
            ->take(4)
            ->get();

        // Combine department names into a simple comma-separated string for cards
        foreach ($featuredHospitals as $hospital) {
            $hospital->departments_list = $hospital->departments->pluck('name')->implode(', ');
        }

        return view('index', compact('featuredHospitals'));
    }

    // 2. Hospitals Directory with City, Category & Keyword Search Filters
    public function hospitals(Request $request)
    {
        $query = Hospital::where('is_active', true)
            ->with(['departments' => function ($q) {
                $q->where('is_active', true);
            }]);

        // Filter by City if selected
        if ($request->filled('city')) {
            $query->where('city', $request->city);
        }

        // Filter by Category (Government / Private) if selected
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Filter by Hospital Name or Address if typed
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('address', 'like', '%' . $search . '%');
            });
        }

        $hospitals = $query->orderBy('name')->get();

        return view('hospitals', compact('hospitals'));
    }

    // 3. Single Hospital Details Page (Departments, Doctors & OPD Timings)
    public function hospitalDetails($id)
    {
        $hospital = Hospital::where('is_active', true)
            ->with([
                'departments' => function ($q) {
                    $q->where('is_active', true);
                },
                'doctors' => function ($q) {
                    $q->where('doctors.is_active', true)
                      ->wherePivot('is_active', true)
                      ->with(['user', 'department']);
                },
                'schedules' => function ($q) {
                    $q->where('is_active', true);
                }
            ])
            ->findOrFail($id);

        return view('hospital-details', compact('hospital'));
    }

    // 4. Doctors Directory with City, Specialty, Hospital & Name Filters
    public function doctors(Request $request)
    {
        $query = Doctor::where('is_active', true)
            ->with([
                'user',
                'department',
                'hospitals' => function ($q) {
                    $q->where('hospitals.is_active', true)
                      ->wherePivot('is_active', true);
                }
            ])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews');

        // Filter by City (checks hospitals where the doctor works)
        if ($request->filled('city')) {
            $city = $request->city;
            $query->whereHas('hospitals', function ($q) use ($city) {
                $q->where('hospitals.city', $city)
                  ->where('hospitals.is_active', true);
            });
        }

        // Filter by Specialty
        if ($request->filled('specialty')) {
            $query->where('specialty', $request->specialty);
        }

        // Filter by Hospital
        if ($request->filled('hospital_id')) {
            $hospitalId = $request->hospital_id;
            $query->whereHas('hospitals', function ($q) use ($hospitalId) {
                $q->where('hospitals.id', $hospitalId);
            });
        }

        // Filter by Doctor Name
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%');
            });
        }

        $doctors = $query->get();

        // Data for filter dropdowns
        $hospitals = Hospital::where('is_active', true)->orderBy('name')->get();
        $specialties = Doctor::where('is_active', true)
            ->distinct()
            ->pluck('specialty');

        return view('doctors', compact('doctors', 'hospitals', 'specialties'));
    }

    // 5. Single Doctor Profile Page (Bio, Hospitals, Weekly Schedule & Patient Reviews)
    public function doctorDetails($id)
    {
        $doctor = Doctor::where('is_active', true)
            ->with([
                'user',
                'department',
                'hospitals' => function ($q) {
                    $q->where('hospitals.is_active', true)
                      ->wherePivot('is_active', true);
                },
                'schedules' => function ($q) {
                    $q->where('is_active', true)->with('hospital');
                },
                'reviews.patient.user'
            ])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->findOrFail($id);

        return view('doctor-details', compact('doctor'));
    }

    // 6. Rule-Based Symptom Helper (Matches Symptoms -> Recommended Specialty & Doctors)
    public function symptomHelper(Request $request)
    {
        $selectedSymptom = $request->input('symptom');
        $recommendedSpecialty = null;
        $advice = null;
        $matchingDoctors = collect();

        // Simple rule-based symptom mapping
        $symptomRules = [
            'fever' => [
                'specialty' => 'General Physician',
                'advice' => 'For fever, flu, body aches, or seasonal infections, consult a General Physician for proper evaluation.'
            ],
            'chest_pain' => [
                'specialty' => 'Cardiologist',
                'advice' => 'For chest tightness, high blood pressure, or irregular heartbeat, consult a Cardiologist promptly.'
            ],
            'child_care' => [
                'specialty' => 'Pediatrician',
                'advice' => 'For infant or child fever, cough, growth checkups, or vaccinations, visit a Pediatrician.'
            ],
            'skin_allergy' => [
                'specialty' => 'Dermatologist',
                'advice' => 'For skin rashes, acne, eczema, or allergic reactions, consult a Dermatologist.'
            ],
        ];

        if ($selectedSymptom && isset($symptomRules[$selectedSymptom])) {
            $recommendedSpecialty = $symptomRules[$selectedSymptom]['specialty'];
            $advice = $symptomRules[$selectedSymptom]['advice'];

            $matchingDoctors = Doctor::where('is_active', true)
                ->where('specialty', $recommendedSpecialty)
                ->with(['user', 'hospitals'])
                ->get();
        }

        return view('symptom-helper', compact(
            'selectedSymptom',
            'recommendedSpecialty',
            'advice',
            'matchingDoctors'
        ));
    }

    // 7. About Page
    public function about()
    {
        return view('about');
    }

    // 8. Contact Us Page
    public function contact()
    {
        return view('contact');
    }

    // 9. Save Contact Us Form Submission to MySQL
    public function storeContact(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        ContactMessage::create($validated);

        return redirect('/contact')->with('success', 'Thank you! Your message has been sent to the MediConnect team.');
    }
}