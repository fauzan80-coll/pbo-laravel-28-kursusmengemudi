<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Instructor extends Model
{
    use HasFactory;

    public const SPECIALIZATION_MANUAL = 'manual';

    public const SPECIALIZATION_AUTOMATIC = 'automatic';

    public const SPECIALIZATION_BOTH = 'both';

    protected $fillable = [
        'name',
        'phone',
        'license_number',
        'certification',
        'transmission_specialization',
        'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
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
