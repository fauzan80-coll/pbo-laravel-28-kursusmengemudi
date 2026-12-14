<?php

namespace App\Domain\Scheduling;

use App\Models\PracticeSchedule;
use App\Models\SimulationExam;
use App\Models\StudentPackage;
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

    public function purchasePackage(int $studentId, int $hourPackageId): StudentPackage;

    public function scheduleLesson(
        int $studentId,
        int $instructorId,
        int $vehicleId,
        CarbonInterface $date,
        string $startTime,
        string $endTime,
        ?string $notes = null,
    ): PracticeSchedule;

    public function scheduleExam(
        int $studentId,
        int $instructorId,
        int $vehicleId,
        CarbonInterface $examAt,
        float $durationHours = 1.0,
        ?string $evaluatorNotes = null,
    ): SimulationExam;

    public function assignResources(
        int $scheduleId,
        int $instructorId,
        int $vehicleId,
    ): PracticeSchedule;

    public function cancelLesson(int $scheduleId): PracticeSchedule;

    public function cancelExam(int $examId): SimulationExam;
}
