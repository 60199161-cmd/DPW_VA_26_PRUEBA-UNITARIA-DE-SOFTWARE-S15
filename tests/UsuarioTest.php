<?php

namespace Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use App\Usuario;

/**
 * @group usuario
 * @covers \App\Usuario
 */
class UsuarioTest extends TestCase
{
    // EJERCICIO 1: assertEquals

    public function testGetNombre()
    {
        $usuario = new Usuario('Alberto Perez', 'alberto@mail.com', 25);
        $this->assertEquals('Alberto Perez', $usuario->getNombre());
    }

    public function testGetEmail()
    {
        $usuario = new Usuario('Alberto Perez', 'alberto@mail.com', 25);
        $this->assertEquals('alberto@mail.com', $usuario->getEmail());
    }

    public function testGetEdad()
    {
        $usuario = new Usuario('Alberto Perez', 'alberto@mail.com', 25);
        $this->assertEquals(25, $usuario->getEdad());
    }

    // EJERCICIO 2: assertTrue y assertFalse

    public function testEsMayorDeEdadConEdadValida()
    {
        $usuario = new Usuario('Alberto Perez', 'alberto@mail.com', 25);
        $this->assertTrue($usuario->esMayorDeEdad());
    }

    public function testEsMayorDeEdadConEdadInvalida()
    {
        $usuario = new Usuario('Ana Gomez', 'ana@mail.com', 16);
        $this->assertFalse($usuario->esMayorDeEdad());
    }

    public function testEsMayorDeEdadConEdadCero()
    {
        $usuario = new Usuario('Luis Torres', 'luis@mail.com', 0);
        $this->assertFalse($usuario->esMayorDeEdad());
    }

    public function testUsuarioValido()
    {
        $usuario = new Usuario('Juan Perez', 'juan@mail.com', 25);
        $this->assertTrue($usuario->esValido());
    }

    public function testUsuarioInvalido()
    {
        $usuario = new Usuario('', '', 0);
        $this->assertFalse($usuario->esValido());
    }

    // EJERCICIO 3: assertInstanceOf

    public function testUsuarioEsInstancia()
    {
        $usuario = new Usuario('Juan Perez', 'juan@mail.com', 25);
        $this->assertInstanceOf(Usuario::class, $usuario);
    }

    public function testUsuarioNoEsInstanciaDeOtraClase()
    {
        $usuario = new Usuario('Juan Perez', 'juan@mail.com', 25);
        $this->assertNotInstanceOf(\Exception::class, $usuario);
    }

    // EJERCICIO 4: assertSame

    public function testGetNombreConAssertSame()
    {
        $usuario = new Usuario('Juan Perez', 'juan@mail.com', 25);
        $this->assertSame('Juan Perez', $usuario->getNombre());
    }

    public function testGetEdadConAssertSame()
    {
        $usuario = new Usuario('Juan Perez', 'juan@mail.com', 25);
        $this->assertSame(25, $usuario->getEdad());
    }

    public function testAssertSameConTiposDiferentes()
    {
        $usuario = new Usuario('Juan Perez', 'juan@mail.com', 25);

        // assertEquals solo verifica valor
        $this->assertEquals(25, $usuario->getEdad());

        // assertSame verifica valor y tipo
        $this->assertSame(25, $usuario->getEdad());
    }

    // EJERCICIO 5: assertNull y assertNotNull

    public function testUsuarioNoEsNull()
    {
        $usuario = new Usuario('Juan Perez', 'juan@mail.com', 25);
        $this->assertNotNull($usuario);
    }

    // EJERCICIO 6: Comparar objetos

    public function testCompararObjetosIguales()
    {
        $usuario1 = new Usuario('Juan Perez', 'juan@mail.com', 25);
        $usuario2 = new Usuario('Juan Perez', 'juan@mail.com', 25);

        // Mismos valores -> assertEquals pasa
        $this->assertEquals($usuario1, $usuario2);
    }

    public function testCompararObjetosDiferentes()
    {
        $usuario1 = new Usuario('Juan Perez', 'juan@mail.com', 25);
        $usuario2 = new Usuario('Ana Gomez', 'ana@mail.com', 30);

        // Diferentes valores -> assertNotEquals pasa
        $this->assertNotEquals($usuario1, $usuario2);
    }

    public function testGetNombreConMensaje()
    {
        $usuario = new Usuario('Alberto Perez', 'alberto@mail.com', 25);

        $this->assertEquals(
            'Alberto Perez',
            $usuario->getNombre(),
            'El nombre no coincide con el esperado'
        );
    }

    // ============================================================
    // TESTS FALTANTES - Casos limite y cobertura adicional
    // ============================================================

    // --- Bordes de esMayorDeEdad ---

    public function testEsMayorDeEdadLimiteExacto18()
    {
        $usuario = new Usuario('Laura Diaz', 'laura@mail.com', 18);
        $this->assertTrue($usuario->esMayorDeEdad());
    }

    public function testEsMayorDeEdadLimite17()
    {
        $usuario = new Usuario('Carlos Ruiz', 'carlos@mail.com', 17);
        $this->assertFalse($usuario->esMayorDeEdad());
    }

    public function testEsMayorDeEdadEdadMuyAlta()
    {
        $usuario = new Usuario('Abuelo Perez', 'abuelo@mail.com', 120);
        $this->assertTrue($usuario->esMayorDeEdad());
    }

    // --- Bordes de esValido ---

    public function testEsValidoSoloNombreVacio()
    {
        $usuario = new Usuario('', 'juan@mail.com', 25);
        $this->assertFalse($usuario->esValido());
    }

    public function testEsValidoSoloEmailVacio()
    {
        $usuario = new Usuario('Juan', '', 25);
        $this->assertFalse($usuario->esValido());
    }

    public function testEsValidoEdadCero()
    {
        $usuario = new Usuario('Juan', 'juan@mail.com', 0);
        $this->assertFalse($usuario->esValido());
    }

    public function testEsValidoEdadNegativa()
    {
        $usuario = new Usuario('Juan', 'juan@mail.com', -5);
        $this->assertFalse($usuario->esValido());
    }

    // --- Tipos de retorno ---

    public function testGetNombreEsString()
    {
        $usuario = new Usuario('Juan Perez', 'juan@mail.com', 25);
        $this->assertIsString($usuario->getNombre());
    }

    public function testGetEmailEsString()
    {
        $usuario = new Usuario('Juan Perez', 'juan@mail.com', 25);
        $this->assertIsString($usuario->getEmail());
    }

    public function testGetEdadEsInt()
    {
        $usuario = new Usuario('Juan Perez', 'juan@mail.com', 25);
        $this->assertIsInt($usuario->getEdad());
    }

    public function testEsMayorDeEdadEsBool()
    {
        $usuario = new Usuario('Juan Perez', 'juan@mail.com', 25);
        $this->assertIsBool($usuario->esMayorDeEdad());
    }

    public function testEsValidoEsBool()
    {
        $usuario = new Usuario('Juan Perez', 'juan@mail.com', 25);
        $this->assertIsBool($usuario->esValido());
    }

    // --- Comparaciones numericas ---

    public function testEdadMayorQue()
    {
        $usuario = new Usuario('Juan Perez', 'juan@mail.com', 25);
        $this->assertGreaterThan(18, $usuario->getEdad());
    }

    public function testEdadMayorIgualQue()
    {
        $usuario = new Usuario('Juan Perez', 'juan@mail.com', 25);
        $this->assertGreaterThanOrEqual(25, $usuario->getEdad());
    }

    public function testEdadMenorQue()
    {
        $usuario = new Usuario('Juan Perez', 'juan@mail.com', 25);
        $this->assertLessThan(30, $usuario->getEdad());
    }

    public function testEdadMenorIgualQue()
    {
        $usuario = new Usuario('Juan Perez', 'juan@mail.com', 25);
        $this->assertLessThanOrEqual(25, $usuario->getEdad());
    }

    // --- Strings vacios y contenido ---

    public function testNombreNoContieneNumeros()
    {
        $usuario = new Usuario('Juan Perez', 'juan@mail.com', 25);
        $this->assertStringNotContainsString('1', $usuario->getNombre());
    }

    public function testEmailContieneArroba()
    {
        $usuario = new Usuario('Juan Perez', 'juan@mail.com', 25);
        $this->assertStringContainsString('@', $usuario->getEmail());
    }

    public function testEmailTerminaEnDominio()
    {
        $usuario = new Usuario('Juan Perez', 'juan@mail.com', 25);
        $this->assertStringEndsWith('mail.com', $usuario->getEmail());
    }

    public function testEmailEmpiezaConNombre()
    {
        $usuario = new Usuario('Juan Perez', 'juan@mail.com', 25);
        $this->assertStringStartsWith('juan', $usuario->getEmail());
    }

    // --- assertEquals vs assertSame con objetos ---

    public function testObjetosIgualesMismoTipo()
    {
        $usuario1 = new Usuario('Juan', 'juan@mail.com', 25);
        $usuario2 = new Usuario('Juan', 'juan@mail.com', 25);

        $this->assertEquals($usuario1, $usuario2);
        // assertEquals compara valores, no referencia
    }

    // --- Ejercicio adicional: assertContains / assertCount / assertEmpty ---

    public function testArrayContieneElemento()
    {
        $numeros = [1, 2, 3, 4, 5];

        $this->assertContains(3, $numeros);
        $this->assertNotContains(6, $numeros);
    }

    public function testArrayTieneTresElementos()
    {
        $numeros = [1, 2, 3];

        $this->assertCount(3, $numeros);
    }

    public function testArrayEstaVacio()
    {
        $vacio = [];

        $this->assertEmpty($vacio);
    }

    public function testArrayNoEstaVacio()
    {
        $numeros = [1, 2, 3];

        $this->assertNotEmpty($numeros);
    }

    // --- Datos parametrizados condataProvider ---

    public static function edadesMayorDeEdadProvider(): array
    {
        return [
            'edad 18' => [18],
            'edad 25' => [25],
            'edad 65' => [65],
            'edad 100' => [100],
        ];
    }

    #[DataProvider('edadesMayorDeEdadProvider')]
    public function testEsMayorDeEdadConMultiplesEdades(int $edad)
    {
        $usuario = new Usuario('Test', 'test@mail.com', $edad);
        $this->assertTrue($usuario->esMayorDeEdad());
    }

    public static function edadesMenorDeEdadProvider(): array
    {
        return [
            'edad 0' => [0],
            'edad 1' => [1],
            'edad 10' => [10],
            'edad 17' => [17],
        ];
    }

    #[DataProvider('edadesMenorDeEdadProvider')]
    public function testEsMenorDeEdadConMultiplesEdades(int $edad)
    {
        $usuario = new Usuario('Test', 'test@mail.com', $edad);
        $this->assertFalse($usuario->esMayorDeEdad());
    }
}
