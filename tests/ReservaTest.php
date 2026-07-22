<?php

use PHPUnit\Framework\TestCase;
use App\Cliente;
use App\Habitacion;
use App\Reserva;

class ReservaTest extends TestCase
{
    private Cliente $cliente;
    private Habitacion $habitacion;

    protected function setUp(): void
    {
        $this->cliente = new Cliente(
            "Juan",
            "juan@test.com",
            "999999999"
        );

        $this->habitacion = new Habitacion(
            1,
            "Simple",
            100
        );
    }

    public function testFechaIngresoInvalida()
    {
        $this->expectException(Exception::class);

        new Reserva(
            $this->cliente,
            $this->habitacion,
            "invalida",
            "2026-12-10"
        );
    }

    public function testFechaIngresoPasada()
    {
        $this->expectException(Exception::class);

        new Reserva(
            $this->cliente,
            $this->habitacion,
            "2020-01-01",
            "2020-01-05"
        );
    }

    public function testFechaSalidaAnterior()
    {
        $this->expectException(Exception::class);

        new Reserva(
            $this->cliente,
            $this->habitacion,
            "2026-12-10",
            "2026-12-05"
        );
    }

    public function testCalcularTotalTresDias()
    {
        $reserva = new Reserva(
            $this->cliente,
            $this->habitacion,
            "2026-12-01",
            "2026-12-04"
        );

        $this->assertEquals(
            300,
            $reserva->calcularTotal()
        );
    }
}