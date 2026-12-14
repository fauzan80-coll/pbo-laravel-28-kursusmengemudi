<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudentPackage extends Model
{
    use HasFactory;

    public const STATUS_ACTIVE = 'active';

    public const STATUS_EXHAUSTED = 'exhausted';

    public const STATUS_EXPIRED = 'expired';

    protected $fillable = [
        'student_id',
        'hour_package_id',
        'purchased_at',
        'expires_at',
        'total_hours',
        'used_hours',
        'remaining_hours',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'purchased_at' => 'date',
            'expires_at' => 'date',
            'total_hours' => 'decimal:2',
            'used_hours' => 'decimal:2',
            'remaining_hours' => 'decimal:2',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function hourPackage(): BelongsTo
    {
        return $this->belongsTo(HourPackage::class);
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
