<?php

use PHPUnit\Framework\TestCase;
use App\Habitacion;

class HabitacionTest extends TestCase
{
    public function testNumeroCero()
    {
        $this->expectException(Exception::class);
        new Habitacion(0, "Simple", 100);
    }

    public function testPrecioCero()
    {
        $this->expectException(Exception::class);
        new Habitacion(1, "Simple", 0);
    }

    public function testReservarHabitacionDisponible()
    {
        $habitacion = new Habitacion(1, "Simple", 100);

        $habitacion->reservar();

        $this->assertFalse($habitacion->isDisponible());
    }

    public function testReservarHabitacionNoDisponible()
    {
        $habitacion = new Habitacion(1, "Simple", 100);

        $habitacion->reservar();

        $this->expectException(Exception::class);

        $habitacion->reservar();
    }
}