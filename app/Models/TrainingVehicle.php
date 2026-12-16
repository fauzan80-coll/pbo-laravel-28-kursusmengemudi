<?php

namespace App\Models;

use App\Domain\Vehicles\AutomaticCar;
use App\Domain\Vehicles\ManualCar;
use App\Domain\Vehicles\TrainingVehicle as DomainTrainingVehicle;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use UnexpectedValueException;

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

    /** Maps the persisted vehicle to the transmission-specific domain object. */
    public function toDomainVehicle(): DomainTrainingVehicle
    {
        $available = $this->status === self::STATUS_AVAILABLE;
        $arguments = [
            $this->plate_number,
            $this->make_and_model,
            $available,
            (float) $this->hourly_rate,
            (float) $this->additional_hourly_charge,
        ];

        return match ($this->transmission_type) {
            ManualCar::TRANSMISSION_TYPE => new ManualCar(...$arguments),
            AutomaticCar::TRANSMISSION_TYPE => new AutomaticCar(...$arguments),
            default => throw new UnexpectedValueException('Tipe transmisi kendaraan tidak dikenal.'),
        };
    }

    public function calculateHourlyRate(): float
    {
        return $this->toDomainVehicle()->calculateHourlyRate();
    }

    public function canBeUsedForSimulation(): bool
    {
        return $this->toDomainVehicle()->canBeUsedForSimulation();
    }

    public function practiceSchedules(): HasMany
    {
        return $this->hasMany(PracticeSchedule::class);
    }

    public function simulationExams(): HasMany
    {
        return $this->hasMany(SimulationExam::class);
    }

    public function maintenances(): HasMany
    {
        return $this->hasMany(VehicleMaintenance::class);
    }
}
