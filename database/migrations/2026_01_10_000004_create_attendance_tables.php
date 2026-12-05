<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Sesiones de clase registradas por el docente
        Schema::create('attendance_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_offering_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('number');       // 1, 2, 3, ...
            $table->date('date');
            $table->string('topic')->nullable();
            $table->timestamps();

            $table->unique(['course_offering_id', 'number']);
        });

        // Asistencia por estudiante y sesión
        Schema::create('attendance_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attendance_session_id')->constrained()->cascadeOnDelete();
            $table->foreignId('enrollment_id')->constrained()->cascadeOnDelete();
            $table->string('status', 2)->default('P');    // P | T | FI | FJ
            $table->string('justification')->nullable();
            $table->timestamps();

            $table->unique(['attendance_session_id', 'enrollment_id'], 'attendance_record_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_records');
        Schema::dropIfExists('attendance_sessions');
    }
};
