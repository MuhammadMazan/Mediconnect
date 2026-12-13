<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hospital extends Model
{
    protected $fillable = [
        'name',
        'category',
        'city',
        'address',
        'phone',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // A hospital has many departments
    public function departments()
    {
        return $this->hasMany(Department::class);
    }

    // Doctors working at this hospital with their consultation fee
    public function doctors()
    {
        return $this->belongsToMany(Doctor::class, 'doctor_hospital')
            ->withPivot(['fee', 'is_active'])
            ->withTimestamps();
    }

    // OPD timings at this hospital
    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    // Appointments booked at this hospital
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}