<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone', 30);
            $table->string('email')->nullable()->unique();
            $table->text('address');
            $table->boolean('is_active')->default(true);
            $table->decimal('remaining_hours', 6, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('instructors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone', 30);
            $table->string('license_number')->unique();
            $table->string('certification')->nullable();
            $table->string('transmission_specialization', 20);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('training_vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('plate_number', 20)->unique();
            $table->string('unit_name');
            $table->string('make_and_model');
            $table->string('transmission_type', 20);
            $table->unsignedSmallInteger('year');
            $table->string('status', 20)->default('available');
            $table->decimal('hourly_rate', 10, 2)->default(0);
            $table->decimal('additional_hourly_charge', 10, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('hour_packages', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->decimal('hours', 6, 2);
            $table->decimal('price', 12, 2);
            $table->string('transmission_supported', 20);
            $table->unsignedSmallInteger('validity_days')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('student_packages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->restrictOnDelete();
            $table->foreignId('hour_package_id')->constrained()->restrictOnDelete();
            $table->date('purchased_at');
            $table->date('expires_at')->nullable();
            $table->decimal('total_hours', 6, 2);
            $table->decimal('used_hours', 6, 2)->default(0);
            $table->decimal('remaining_hours', 6, 2);
            $table->string('status', 20)->default('active');
            $table->timestamps();
            $table->index(['student_id', 'status']);
        });

        Schema::create('practice_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->restrictOnDelete();
            $table->foreignId('instructor_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('training_vehicle_id')->nullable()->constrained()->restrictOnDelete();
            $table->date('schedule_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->decimal('duration_hours', 4, 2);
            $table->string('status', 20)->default('scheduled');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['schedule_date', 'status']);
        });

        Schema::create('simulation_exams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->restrictOnDelete();
            $table->foreignId('instructor_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('training_vehicle_id')->nullable()->constrained()->restrictOnDelete();
            $table->dateTime('exam_at');
            $table->decimal('score', 5, 2)->nullable();
            $table->string('status', 20)->default('scheduled');
            $table->text('evaluator_notes')->nullable();
            $table->timestamps();
            $table->index(['exam_at', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('simulation_exams');
        Schema::dropIfExists('practice_schedules');
        Schema::dropIfExists('student_packages');
        Schema::dropIfExists('hour_packages');
        Schema::dropIfExists('training_vehicles');
        Schema::dropIfExists('instructors');
        Schema::dropIfExists('students');
    }
};
