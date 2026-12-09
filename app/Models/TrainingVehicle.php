<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TrainingVehicle extends Model
{
    use HasFactory;

    public const STATUS_AVAILABLE = 'available';

    public const STATUS_MAINTENANCE = 'maintenance';

    public const STATUS_UNAVAILABLE = 'unavailable';

    protected $fillable = [
        'plate_number',
        'unit_name',
        'make_and_model',
        'transmission_type',
        'year',
        'status',
        'hourly_rate',
        'additional_hourly_charge',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'hourly_rate' => 'decimal:2',
            'additional_hourly_charge' => 'decimal:2',
        ];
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
