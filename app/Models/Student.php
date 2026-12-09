<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'email',
        'address',
        'is_active',
        'remaining_hours',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'remaining_hours' => 'decimal:2'];
    }

    public function packages(): HasMany
    {
        return $this->hasMany(StudentPackage::class);
    }

    public function practiceSchedules(): HasMany
    {
        return $this->hasMany(PracticeSchedule::class);
    }

    public function simulationExams(): HasMany
    {
        return $this->hasMany(SimulationExam::class);
    }
}
