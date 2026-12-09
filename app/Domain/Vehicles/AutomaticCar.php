<?php

namespace App\Domain\Vehicles;

class AutomaticCar extends TrainingVehicle
{
    public function getTransmissionType(): string
    {
        return 'automatic';
    }

    public function calculateHourlyRate(): float
    {
        return $this->baseHourlyRate + $this->additionalHourlyCharge;
    }
}
