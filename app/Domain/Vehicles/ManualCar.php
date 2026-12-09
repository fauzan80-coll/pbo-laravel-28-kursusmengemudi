<?php

namespace App\Domain\Vehicles;

class ManualCar extends TrainingVehicle
{
    public function getTransmissionType(): string
    {
        return 'manual';
    }

    public function calculateHourlyRate(): float
    {
        return $this->baseHourlyRate + $this->additionalHourlyCharge;
    }
}
