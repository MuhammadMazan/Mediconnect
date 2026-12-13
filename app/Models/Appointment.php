<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'patient_id',
        'doctor_id',
        'hospital_id',
        'appointment_date',
        'token_number',
        'estimated_time',
        'status',
        'symptoms',
    ];

    protected $casts = [
        'appointment_date' => 'date',
    ];

    // The patient who booked this appointment
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    // The doctor for this appointment
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    // The hospital where the visit takes place
    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }

    // One appointment can have one medical record / prescription
    public function medicalRecord()
    {
        return $this->hasOne(MedicalRecord::class);
    }

    // One completed appointment can have one patient rating
    public function review()
    {
        return $this->hasOne(Review::class);
    }
}