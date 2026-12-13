<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $fillable = [
        'user_id',
        'phone',
        'gender',
        'age',
        'blood_group',
        'city',
        'address',
    ];

    // Each patient belongs to one user login account
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // A patient can book many appointments
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    // A patient can have many medical records
    public function medicalRecords()
    {
        return $this->hasMany(MedicalRecord::class);
    }

    // A patient can write reviews for completed visits
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}