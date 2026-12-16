<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VehicleMaintenance extends Model
{
    use HasFactory;

    protected $fillable = [
        'training_vehicle_id',
        'maintenance_type',
        'maintenance_date',
        'cost',
        'odometer',
        'notes',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'maintenance_date' => 'date',
            'cost' => 'decimal:2',
            'odometer' => 'integer',
            'completed_at' => 'datetime',
        ];
    }

    public function trainingVehicle(): BelongsTo
    {
        return $this->belongsTo(TrainingVehicle::class);
    }
}
