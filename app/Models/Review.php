<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'appointment_id',
        'patient_id',
        'doctor_id',
        'rating',
        'comment',
    ];

    // The completed visit being rated
    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    // The patient who submitted the rating
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    // The doctor who received the rating
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
}