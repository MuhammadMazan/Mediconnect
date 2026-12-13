<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Connects doctors to hospitals and stores each doctor's consultation fee there
        Schema::create('doctor_hospital', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained()->onDelete('cascade');
            $table->foreignId('hospital_id')->constrained()->onDelete('cascade');
            $table->decimal('fee', 8, 2)->default(1000.00);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            // Prevent assigning the same doctor twice to the same hospital
            $table->unique(['doctor_id', 'hospital_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctor_hospital');
    }
};