<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    protected $fillable = [
        'user_id',
        'department_id',
        'specialty',
        'qualification',
        'experience_years',
        'phone',
        'bio',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Doctor's login account
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Doctor's primary department
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    // Hospitals where this doctor practices and their fee at each
    public function hospitals()
    {
        return $this->belongsToMany(Hospital::class, 'doctor_hospital')
            ->withPivot(['fee', 'is_active'])
            ->withTimestamps();
    }

    // Weekly OPD days and start/end times
    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    // Appointments booked with this doctor
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    // Prescriptions and diagnoses written by this doctor
    public function medicalRecords()
    {
        return $this->hasMany(MedicalRecord::class);
    }

    // Patient ratings for this doctor
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}