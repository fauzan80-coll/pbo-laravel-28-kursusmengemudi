<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SimulationExam extends Model
{
    use HasFactory;

    public const STATUS_SCHEDULED = 'scheduled';

    public const STATUS_PASSED = 'passed';

    public const STATUS_FAILED = 'failed';

    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'student_id',
        'student_package_id',
        'instructor_id',
        'training_vehicle_id',
        'exam_at',
        'duration_hours',
        'score',
        'status',
        'evaluator_notes',
    ];

    protected function casts(): array
    {
        return [
            'exam_at' => 'datetime',
            'score' => 'decimal:2',
            'duration_hours' => 'decimal:2',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function studentPackage(): BelongsTo
    {
        return $this->belongsTo(StudentPackage::class);
    }

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(Instructor::class);
    }

    public function trainingVehicle(): BelongsTo
    {
        return $this->belongsTo(TrainingVehicle::class);
    }
}
