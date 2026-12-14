<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('practice_schedules', function (Blueprint $table) {
            $table->foreignId('student_package_id')
                ->nullable()
                ->constrained('student_packages')
                ->nullOnDelete();
        });

        Schema::table('simulation_exams', function (Blueprint $table) {
            $table->foreignId('student_package_id')
                ->nullable()
                ->constrained('student_packages')
                ->nullOnDelete();
            $table->decimal('duration_hours', 4, 2)->default(1);
        });
    }

    public function down(): void
    {
        Schema::table('simulation_exams', function (Blueprint $table) {
            $table->dropConstrainedForeignId('student_package_id');
            $table->dropColumn('duration_hours');
        });

        Schema::table('practice_schedules', function (Blueprint $table) {
            $table->dropConstrainedForeignId('student_package_id');
        });
    }
};
