<?php

use PHPUnit\Framework\TestCase;
use App\Cliente;


class ClienteTest extends TestCase
{
    public function testNombreVacio()
    {
        $this->expectException(Exception::class);
        new Cliente("", "correo@test.com", "999999999");
    }

    public function testEmailInvalido()
    {
        $this->expectException(Exception::class);
        new Cliente("Juan", "invalido", "999999999");
    }
}