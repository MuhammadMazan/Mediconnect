<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicalRecord extends Model
{
    protected $fillable = [
        'appointment_id',
        'patient_id',
        'doctor_id',
        'diagnosis',
        'prescription',
        'notes',
        'next_visit_date',
    ];

    protected $casts = [
        'next_visit_date' => 'date',
    ];

    // The appointment this prescription belongs to
    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    // The patient who owns this record
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    // The doctor who wrote this record
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
}