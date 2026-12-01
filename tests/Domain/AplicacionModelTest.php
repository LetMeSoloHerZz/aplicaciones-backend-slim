<?php

declare(strict_types=1);

namespace Tests\Domain;

use App\Domain\Enums\CategoriaAplicacion;
use App\Domain\Enums\Licencia;
use App\Domain\Enums\SistemaOperativo;
use App\Domain\Exceptions\InvalidAplicacionException;
use App\Domain\Models\AplicacionModel;
use App\Domain\ValueObjects\AplicacionCorreo;
use App\Domain\ValueObjects\AplicacionId;
use App\Domain\ValueObjects\AplicacionNombre;
use App\Domain\ValueObjects\AplicacionWeb;
use App\Domain\ValueObjects\Precio;
use App\Domain\ValueObjects\TamanoInstalador;
use PHPUnit\Framework\TestCase;

final class AplicacionModelTest extends TestCase
{
    private function build(
        int $bits = 64,
        ?string $secundario = 'JavaScript',
        Licencia $licencia = Licencia::OPEN_SOURCE,
        float $precio = 0.0,
        string $principal = 'TypeScript',
    ): AplicacionModel {
        return new AplicacionModel(
            AplicacionId::generate(),
            AplicacionNombre::fromString('Visual Studio Code'),
            '  Microsoft ',
            CategoriaAplicacion::DESARROLLO,
            $principal,
            $secundario,
            false,
            false,
            $bits,
            SistemaOperativo::MULTIPLATAFORMA,
            '4 GB de RAM',
            $licencia,
            Precio::fromNumeric($precio),
            'Editor de codigo.',
            AplicacionWeb::fromNullable('https://code.visualstudio.com'),
            AplicacionCorreo::fromString('soporte@ejemplo.com'),
            TamanoInstalador::fromNumeric(95.5),
        );
    }

    public function testValidAplicacionNormalizesTexts(): void
    {
        $app = $this->build();

        $this->assertSame('Microsoft', $app->proveedor);
        $this->assertTrue($app->isFree());
        $this->assertSame(64, $app->numBits);
    }

    public function testBitsOnly32Or64(): void
    {
        $this->assertSame(32, $this->build(32)->numBits);

        $this->expectException(InvalidAplicacionException::class);
        $this->build(16);
    }

    public function testSecondaryLanguageMustDifferFromPrimaryIgnoringCase(): void
    {
        $this->expectException(InvalidAplicacionException::class);
        $this->expectExceptionMessage('secondary language');

        $this->build(64, 'typescript', Licencia::OPEN_SOURCE, 0.0, 'TypeScript');
    }

    public function testSecondaryLanguageIsOptional(): void
    {
        $this->assertNull($this->build(64, null)->lenguajeSecundario);
        $this->assertNull($this->build(64, '   ')->lenguajeSecundario);
    }

    public function testFreeLicensesRequireZeroPrice(): void
    {
        $this->expectException(InvalidAplicacionException::class);
        $this->expectExceptionMessage('requires the price to be zero');

        $this->build(64, 'Go', Licencia::GRATUITA, 5.0);
    }

    public function testOpenSourceRequiresZeroPrice(): void
    {
        $this->expectException(InvalidAplicacionException::class);

        $this->build(64, 'Go', Licencia::OPEN_SOURCE, 1.0);
    }

    public function testCommercialRequiresPositivePrice(): void
    {
        $this->expectException(InvalidAplicacionException::class);
        $this->expectExceptionMessage('greater than zero');

        $this->build(64, 'Go', Licencia::COMERCIAL, 0.0);
    }

    public function testCommercialWithPriceIsAccepted(): void
    {
        $app = $this->build(64, 'Go', Licencia::COMERCIAL, 22.99);

        $this->assertFalse($app->isFree());
        $this->assertSame(22.99, $app->precio->value());
    }

    public function testShareWareAndFreemiumAcceptAnyPrice(): void
    {
        $this->assertSame(0.0, $this->build(64, 'Go', Licencia::SHAREWARE, 0.0)->precio->value());
        $this->assertSame(9.5, $this->build(64, 'Go', Licencia::FREEMIUM, 9.5)->precio->value());
    }

    public function testUpdateKeepsIdAndReappliesRules(): void
    {
        $app = $this->build();

        $updated = $app->update(
            AplicacionNombre::fromString('Otro Nombre'),
            'Proveedor',
            CategoriaAplicacion::OTRA,
            'Java',
            null,
            true,
            true,
            32,
            SistemaOperativo::LINUX,
            null,
            Licencia::COMERCIAL,
            Precio::fromNumeric(10),
            null,
            null,
            AplicacionCorreo::fromString('otro@ejemplo.com'),
            TamanoInstalador::fromNumeric(10),
        );

        $this->assertTrue($app->id->equals($updated->id));
        $this->assertSame('Otro Nombre', $updated->nombre->value());
        $this->assertSame(32, $updated->numBits);
        $this->assertSame('Visual Studio Code', $app->nombre->value());
    }

    public function testRequiredTextCannotBeEmptyOrTooLong(): void
    {
        $this->expectException(InvalidAplicacionException::class);

        $this->build(64, null, Licencia::OPEN_SOURCE, 0.0, '   ');
    }
}
