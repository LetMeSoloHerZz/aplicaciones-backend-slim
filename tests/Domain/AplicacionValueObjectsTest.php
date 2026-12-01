<?php

declare(strict_types=1);

namespace Tests\Domain;

use App\Domain\Enums\CategoriaAplicacion;
use App\Domain\Enums\Licencia;
use App\Domain\Enums\SistemaOperativo;
use App\Domain\Exceptions\InvalidAplicacionException;
use App\Domain\ValueObjects\AplicacionCorreo;
use App\Domain\ValueObjects\AplicacionId;
use App\Domain\ValueObjects\AplicacionNombre;
use App\Domain\ValueObjects\AplicacionWeb;
use App\Domain\ValueObjects\Precio;
use App\Domain\ValueObjects\TamanoInstalador;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class AplicacionValueObjectsTest extends TestCase
{
    public function testIdRoundTrip(): void
    {
        $id = AplicacionId::generate();

        $this->assertTrue($id->equals(AplicacionId::fromString(strtoupper($id->value()))));
    }

    public function testIdRejectsInvalid(): void
    {
        $this->expectException(InvalidAplicacionException::class);

        AplicacionId::fromString('123');
    }

    public function testNombreIsTrimmedAndBounded(): void
    {
        $this->assertSame('Mi App', AplicacionNombre::fromString('  Mi App ')->value());

        $this->expectException(InvalidAplicacionException::class);
        AplicacionNombre::fromString('A');
    }

    public function testNombreRejectsTooLong(): void
    {
        $this->expectException(InvalidAplicacionException::class);

        AplicacionNombre::fromString(str_repeat('n', 101));
    }

    public function testCorreoIsLowercased(): void
    {
        $this->assertSame('soporte@ejemplo.com', AplicacionCorreo::fromString('Soporte@Ejemplo.com')->value());
    }

    public function testCorreoRejectsInvalid(): void
    {
        $this->expectException(InvalidAplicacionException::class);

        AplicacionCorreo::fromString('no-es-correo');
    }

    public function testWebIsOptional(): void
    {
        $this->assertNull(AplicacionWeb::fromNullable(null));
        $this->assertNull(AplicacionWeb::fromNullable('   '));
        $this->assertSame('https://example.com/x', AplicacionWeb::fromNullable('https://example.com/x')?->value());
    }

    #[DataProvider('invalidWebs')]
    public function testWebRejectsInvalid(string $web): void
    {
        $this->expectException(InvalidAplicacionException::class);

        AplicacionWeb::fromNullable($web);
    }

    /** @return array<string, array{string}> */
    public static function invalidWebs(): array
    {
        return [
            'no scheme' => ['example.com'],
            'ftp' => ['ftp://example.com'],
            'javascript' => ['javascript:alert(1)'],
            'spaces' => ['https://exa mple.com'],
        ];
    }

    public function testPrecioRoundsToTwoDecimals(): void
    {
        $this->assertSame(10.46, Precio::fromNumeric('10.456')->value());
        $this->assertTrue(Precio::fromNumeric(0)->isZero());
        $this->assertFalse(Precio::fromNumeric('0.01')->isZero());
    }

    #[DataProvider('invalidPrices')]
    public function testPrecioRejectsInvalid(string $price): void
    {
        $this->expectException(InvalidAplicacionException::class);

        Precio::fromNumeric($price);
    }

    /** @return array<string, array{string}> */
    public static function invalidPrices(): array
    {
        return [
            'negative' => ['-1'],
            'text' => ['gratis'],
            'empty' => [''],
            'too big' => ['100000000'],
        ];
    }

    public function testTamanoMustBePositive(): void
    {
        $this->assertSame(95.5, TamanoInstalador::fromNumeric('95.50')->value());

        $this->expectException(InvalidAplicacionException::class);
        TamanoInstalador::fromNumeric(0);
    }

    public function testEnumsParseIgnoringCaseAndRejectUnknown(): void
    {
        $this->assertSame(CategoriaAplicacion::JUEGOS, CategoriaAplicacion::fromInput(' juegos '));
        $this->assertSame(SistemaOperativo::MACOS, SistemaOperativo::fromInput('macos'));
        $this->assertSame(Licencia::OPEN_SOURCE, Licencia::fromInput('open_source'));
        $this->assertTrue(Licencia::GRATUITA->requiresZeroPrice());
        $this->assertTrue(Licencia::OPEN_SOURCE->requiresZeroPrice());
        $this->assertFalse(Licencia::COMERCIAL->requiresZeroPrice());
        $this->assertTrue(Licencia::COMERCIAL->requiresPositivePrice());
        $this->assertFalse(Licencia::FREEMIUM->requiresPositivePrice());
    }

    public function testUnknownCategoriaListsAllowedValues(): void
    {
        $this->expectException(InvalidAplicacionException::class);
        $this->expectExceptionMessage('EDUCACION');

        CategoriaAplicacion::fromInput('NOEXISTE');
    }

    public function testUnknownLicenciaIsRejected(): void
    {
        $this->expectException(InvalidAplicacionException::class);

        Licencia::fromInput('PIRATA');
    }

    public function testUnknownSistemaOperativoIsRejected(): void
    {
        $this->expectException(InvalidAplicacionException::class);

        SistemaOperativo::fromInput('SYMBIAN');
    }
}
