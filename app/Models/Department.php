<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $fillable = [
        'hospital_id',
        'name',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Each department belongs to one hospital
    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }

    // A department has many doctors
    public function doctors()
    {
        return $this->hasMany(Doctor::class);
    }
}