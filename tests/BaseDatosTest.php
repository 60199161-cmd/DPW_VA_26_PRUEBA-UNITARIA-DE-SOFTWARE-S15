<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/BaseDatos.php';

class BaseDatosTest extends TestCase
{
    private BaseDatos $bd;

    protected function setUp(): void
    {
        $this->bd = new BaseDatos();
    }

    protected function tearDown(): void
    {
        unset($this->bd);
    }

    public static function setUpBeforeClass(): void
    {
        echo "\nPreparando la base de datos...\n";
    }

    public static function tearDownAfterClass(): void
    {
        echo "\nFinalizando las pruebas...\n";
    }

    public function testInsertarUsuario()
    {
        $resultado = $this->bd->insertarUsuario("Juan", "juan@gmail.com");
        $this->assertTrue($resultado);
    }

    public function testContarUsuarios()
    {
        $this->bd->insertarUsuario("Juan", "juan@gmail.com");
        $this->assertEquals(1, $this->bd->contarUsuarios());
    }

    public function testEmailVacio()
    {
        $resultado = $this->bd->insertarUsuario("Carlos", "");
        $this->assertFalse($resultado);
    }

    public function testNombreMuyLargo()
    {
        $nombre = str_repeat("A", 200);
        $resultado = $this->bd->insertarUsuario($nombre, "correo@gmail.com");
        $this->assertTrue($resultado);
    }

    public function testInsertar100Usuarios()
    {
        for ($i = 1; $i <= 100; $i++) {
            $this->bd->insertarUsuario("Usuario".$i, "usuario".$i."@gmail.com");
        }

        $this->assertEquals(100, $this->bd->contarUsuarios());
    }
}