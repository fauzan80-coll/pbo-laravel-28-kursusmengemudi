<?php

namespace App\Domain\Vehicles;

class ManualCar extends TrainingVehicle
{
    public const TRANSMISSION_TYPE = 'manual';

    public function getTransmissionType(): string
    {
        return self::TRANSMISSION_TYPE;
    }

    public function calculateHourlyRate(): float
    {
        return $this->baseHourlyRate + $this->additionalHourlyCharge;
    }
}
