<?php

namespace App\Domain\Vehicles;

class AutomaticCar extends TrainingVehicle
{
    public const TRANSMISSION_TYPE = 'automatic';

    public function getTransmissionType(): string
    {
        return self::TRANSMISSION_TYPE;
    }

    public function calculateHourlyRate(): float
    {
        return $this->baseHourlyRate + $this->additionalHourlyCharge;
    }
}
