<?php

namespace App\Domain\Vehicles;

use InvalidArgumentException;

abstract class TrainingVehicle
{
    public function __construct(
        private readonly string $plateNumber,
        private readonly string $makeAndModel,
        private readonly bool $available,
        protected readonly float $baseHourlyRate,
        protected readonly float $additionalHourlyCharge = 0,
    ) {
        if (trim($this->plateNumber) === '' || trim($this->makeAndModel) === '') {
            throw new InvalidArgumentException('Nomor plat dan model kendaraan wajib diisi.');
        }

        if (! is_finite($this->baseHourlyRate) || ! is_finite($this->additionalHourlyCharge)
            || $this->baseHourlyRate < 0 || $this->additionalHourlyCharge < 0) {
            throw new InvalidArgumentException('Tarif kendaraan tidak boleh negatif atau tidak valid.');
        }
    }

    abstract public function getTransmissionType(): string;

    abstract public function calculateHourlyRate(): float;

    public function canBeUsedForSimulation(): bool
    {
        return $this->available;
    }

    public function getPlateNumber(): string
    {
        return $this->plateNumber;
    }

    public function getMakeAndModel(): string
    {
        return $this->makeAndModel;
    }

    public function getBaseHourlyRate(): float
    {
        return $this->baseHourlyRate;
    }

    public function getAdditionalHourlyCharge(): float
    {
        return $this->additionalHourlyCharge;
    }
}
