<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// =====================================================
// PUBLIC ROUTES (ACCESSIBLE TO ALL VISITORS)
// =====================================================
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/hospitals', [PublicController::class, 'hospitals'])->name('hospitals');
Route::get('/hospitals/{id}', [PublicController::class, 'hospitalDetails'])->name('hospitals.show');
Route::get('/doctors', [PublicController::class, 'doctors'])->name('doctors');
Route::get('/doctors/{id}', [PublicController::class, 'doctorDetails'])->name('doctors.show');
Route::get('/symptom-helper', [PublicController::class, 'symptomHelper'])->name('symptom.helper');
Route::get('/about', [PublicController::class, 'about'])->name('about');
Route::get('/contact', [PublicController::class, 'contact'])->name('contact');
Route::post('/contact', [PublicController::class, 'storeContact'])->name('contact.store');

// =====================================================
// AUTHENTICATION ROUTES (LOGIN, REGISTER, LOGOUT)
// =====================================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// =====================================================
// PATIENT-PROTECTED ROUTES
// =====================================================
Route::middleware(['auth', 'role:patient'])->group(function () {
    Route::get('/patient-dashboard', [PatientController::class, 'dashboard'])->name('patient.dashboard');
    Route::post('/patient/profile', [PatientController::class, 'updateProfile'])->name('patient.profile.update');

    // Appointment Booking, Token Slip, Cancel & Rating
    Route::get('/book-appointment', [BookingController::class, 'create'])->name('appointments.create');
    Route::post('/book-appointment', [BookingController::class, 'store'])->name('appointments.store');
    Route::get('/appointments/{id}/slip', [BookingController::class, 'showSlip'])->name('appointments.slip');
    Route::post('/appointments/{id}/cancel', [PatientController::class, 'cancelAppointment'])->name('appointments.cancel');
    Route::post('/appointments/{id}/review', [PatientController::class, 'storeReview'])->name('appointments.review');
});

// =====================================================
// DOCTOR-PROTECTED ROUTES
// =====================================================
Route::middleware(['auth', 'role:doctor'])->group(function () {
    Route::get('/doctor-dashboard', [DoctorController::class, 'dashboard'])->name('doctor.dashboard');
    Route::post('/doctor/appointments/{id}/serve', [DoctorController::class, 'startServing'])->name('doctor.appointments.serve');
    Route::post('/doctor/appointments/{id}/miss', [DoctorController::class, 'markMissed'])->name('doctor.appointments.miss');
    Route::post('/doctor/appointments/{id}/complete', [DoctorController::class, 'completeConsultation'])->name('doctor.appointments.complete');
    Route::post('/doctor/profile', [DoctorController::class, 'updateProfile'])->name('doctor.profile.update');
});

// =====================================================
// ADMIN-PROTECTED ROUTES
// =====================================================
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin-dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Hospitals & Departments
    Route::post('/admin/hospitals', [AdminController::class, 'storeHospital'])->name('admin.hospitals.store');
    Route::post('/admin/hospitals/{id}/toggle', [AdminController::class, 'toggleHospital'])->name('admin.hospitals.toggle');
    Route::post('/admin/departments', [AdminController::class, 'storeDepartment'])->name('admin.departments.store');

    // Doctors, Hospital Assignments & Weekly OPD Schedules
    Route::post('/admin/doctors', [AdminController::class, 'storeDoctor'])->name('admin.doctors.store');
    Route::post('/admin/doctors/assign-hospital', [AdminController::class, 'assignDoctorHospital'])->name('admin.doctors.assign');
    Route::post('/admin/schedules', [AdminController::class, 'storeSchedule'])->name('admin.schedules.store');
    Route::post('/admin/schedules/{id}/delete', [AdminController::class, 'deleteSchedule'])->name('admin.schedules.delete');

    // User Account Status & Contact Us Inbox
    Route::post('/admin/users/{id}/toggle', [AdminController::class, 'toggleUserStatus'])->name('admin.users.toggle');
    Route::post('/admin/messages/{id}/read', [AdminController::class, 'markMessageRead'])->name('admin.messages.read');
});