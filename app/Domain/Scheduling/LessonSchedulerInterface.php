<?php

namespace App\Domain\Scheduling;

use App\Models\PracticeSchedule;
use Carbon\CarbonInterface;

interface LessonSchedulerInterface
{
    public function isSlotAvailable(
        int $studentId,
        int $instructorId,
        int $vehicleId,
        CarbonInterface $date,
        string $startTime,
        string $endTime,
        ?int $exceptScheduleId = null,
    ): bool;

    public function calculateDurationHours(string $startTime, string $endTime): float;

    public function assignResources(
        int $scheduleId,
        int $instructorId,
        int $vehicleId,
    ): PracticeSchedule;
}
