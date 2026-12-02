<?php

declare(strict_types=1);

namespace Tests\Infrastructure;

use App\Domain\Enums\CategoriaAplicacion;
use App\Domain\Enums\Licencia;
use App\Domain\Enums\SistemaOperativo;
use App\Domain\Exceptions\AplicacionAlreadyExistsException;
use App\Domain\Models\AplicacionModel;
use App\Domain\ValueObjects\AplicacionCorreo;
use App\Domain\ValueObjects\AplicacionId;
use App\Domain\ValueObjects\AplicacionNombre;
use App\Domain\ValueObjects\AplicacionWeb;
use App\Domain\ValueObjects\Precio;
use App\Domain\ValueObjects\TamanoInstalador;
use App\Infrastructure\Adapters\Out\Persistence\Mappers\AplicacionPersistenceMapper;
use App\Infrastructure\Adapters\Out\Persistence\Repositories\PdoAplicacionRepository;
use PHPUnit\Framework\TestCase;
use Tests\Infrastructure\Support\SqliteDatabase;

final class PdoAplicacionRepositoryTest extends TestCase
{
    private PdoAplicacionRepository $repo;

    protected function setUp(): void
    {
        $this->repo = new PdoAplicacionRepository(SqliteDatabase::create(), new AplicacionPersistenceMapper());
    }

    private function app(string $nombre = 'Visual Studio Code', ?string $secundario = 'JavaScript'): AplicacionModel
    {
        return new AplicacionModel(
            AplicacionId::generate(),
            AplicacionNombre::fromString($nombre),
            'Microsoft',
            CategoriaAplicacion::DESARROLLO,
            'TypeScript',
            $secundario,
            true,
            false,
            64,
            SistemaOperativo::MULTIPLATAFORMA,
            '4 GB de RAM',
            Licencia::COMERCIAL,
            Precio::fromNumeric(49.9),
            'Editor de codigo.',
            AplicacionWeb::fromNullable('https://code.visualstudio.com'),
            AplicacionCorreo::fromString('soporte@ejemplo.com'),
            TamanoInstalador::fromNumeric(95.5),
        );
    }

    public function testSaveAndFindByIdRoundTripsEveryField(): void
    {
        $app = $this->app();
        $this->repo->save($app);

        $found = $this->repo->getById($app->id);

        $this->assertNotNull($found);
        $this->assertSame('Visual Studio Code', $found->nombre->value());
        $this->assertSame(CategoriaAplicacion::DESARROLLO, $found->categoria);
        $this->assertSame('JavaScript', $found->lenguajeSecundario);
        $this->assertTrue($found->usaBd);
        $this->assertFalse($found->requiereConexionRed);
        $this->assertSame(64, $found->numBits);
        $this->assertSame(Licencia::COMERCIAL, $found->licencia);
        $this->assertSame(49.9, $found->precio->value());
        $this->assertSame(95.5, $found->tamanoInstalador->value());
        $this->assertSame('https://code.visualstudio.com', $found->web?->value());
    }

    public function testOptionalFieldsCanBeNull(): void
    {
        $app = $this->app('App Sin Secundario', null);
        $this->repo->save($app);

        $found = $this->repo->getById($app->id);

        $this->assertNull($found->lenguajeSecundario);
    }

    public function testFindByNombreIgnoresCase(): void
    {
        $this->repo->save($this->app());

        $found = $this->repo->getByNombre(AplicacionNombre::fromString('VISUAL studio CODE'));

        $this->assertNotNull($found);
    }

    public function testUpdateDeleteAndGetAll(): void
    {
        $a = $this->app('Alfa App');
        $b = $this->app('Beta App');
        $this->repo->save($b);
        $this->repo->save($a);

        $all = $this->repo->getAll();
        $this->assertCount(2, $all);
        $this->assertSame('Alfa App', $all[0]->nombre->value());

        $changed = $a->update(
            $a->nombre,
            'Otra Empresa',
            $a->categoria,
            $a->lenguajePrincipal,
            $a->lenguajeSecundario,
            $a->usaBd,
            $a->requiereConexionRed,
            32,
            $a->sistemaOperativo,
            $a->requisitosHardware,
            $a->licencia,
            $a->precio,
            $a->descripcion,
            $a->web,
            $a->correo,
            $a->tamanoInstalador,
        );
        $this->repo->update($changed);
        $this->assertSame(32, $this->repo->getById($a->id)->numBits);
        $this->assertSame('Otra Empresa', $this->repo->getById($a->id)->proveedor);

        $this->repo->deleteById($a->id);
        $this->assertNull($this->repo->getById($a->id));
        $this->assertCount(1, $this->repo->getAll());
    }

    public function testDatabaseUniqueConstraintIsTranslated(): void
    {
        $this->repo->save($this->app('Repetida'));

        $this->expectException(AplicacionAlreadyExistsException::class);

        $this->repo->save($this->app('Repetida'));
    }
}
