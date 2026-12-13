<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Stores patient appointment bookings and generated token numbers
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            $table->foreignId('doctor_id')->constrained()->onDelete('cascade');
            $table->foreignId('hospital_id')->constrained()->onDelete('cascade');
            $table->date('appointment_date');
            $table->unsignedInteger('token_number');
            $table->time('estimated_time');
            $table->enum('status', ['booked', 'serving', 'completed', 'missed', 'cancelled'])->default('booked');
            $table->text('symptoms')->nullable();
            $table->timestamps();

            // Unique key prevents two patients from ever getting the same token number
            $table->unique(['doctor_id', 'hospital_id', 'appointment_date', 'token_number'], 'unique_doctor_hospital_date_token');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};