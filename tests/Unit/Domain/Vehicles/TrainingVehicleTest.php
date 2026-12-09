<?php

namespace Tests\Unit\Domain\Vehicles;

use App\Domain\Vehicles\AutomaticCar;
use App\Domain\Vehicles\ManualCar;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class TrainingVehicleTest extends TestCase
{
    public function test_manual_and_automatic_cars_calculate_their_hourly_rates(): void
    {
        $manual = new ManualCar('D 1234 ABC', 'Toyota Avanza', true, 125000);
        $automatic = new AutomaticCar('D 5678 DEF', 'Toyota Agya', true, 140000, 15000);

        $this->assertSame('manual', $manual->getTransmissionType());
        $this->assertSame(125000.0, $manual->calculateHourlyRate());
        $this->assertSame('automatic', $automatic->getTransmissionType());
        $this->assertSame(155000.0, $automatic->calculateHourlyRate());
        $this->assertTrue($manual->canBeUsedForSimulation());
    }

    public function test_unavailable_vehicle_cannot_be_used_and_negative_rates_are_rejected(): void
    {
        $vehicle = new ManualCar('D 1234 ABC', 'Toyota Avanza', false, 125000);

        $this->assertFalse($vehicle->canBeUsedForSimulation());
        $this->expectException(InvalidArgumentException::class);
        new ManualCar('D 1234 ABC', 'Toyota Avanza', true, -1);
    }
}
