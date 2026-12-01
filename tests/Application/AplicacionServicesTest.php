<?php

declare(strict_types=1);

namespace Tests\Application;

use App\Application\Dto\Command\CreateAplicacionCommand;
use App\Application\Dto\Command\DeleteAplicacionCommand;
use App\Application\Dto\Command\UpdateAplicacionCommand;
use App\Application\Dto\Query\GetAplicacionByIdQuery;
use App\Application\Mappers\AplicacionMapper;
use App\Application\Services\CreateAplicacionService;
use App\Application\Services\DeleteAplicacionService;
use App\Application\Services\GetAllAplicacionesService;
use App\Application\Services\GetAplicacionByIdService;
use App\Application\Services\UpdateAplicacionService;
use App\Domain\Exceptions\AplicacionAlreadyExistsException;
use App\Domain\Exceptions\AplicacionNotFoundException;
use App\Domain\Exceptions\InvalidAplicacionException;
use App\Domain\ValueObjects\AplicacionId;
use PHPUnit\Framework\TestCase;
use Tests\Application\Fakes\InMemoryAplicacionRepository;

final class AplicacionServicesTest extends TestCase
{
    private InMemoryAplicacionRepository $repo;
    private CreateAplicacionService $create;
    private UpdateAplicacionService $update;
    private DeleteAplicacionService $delete;
    private GetAplicacionByIdService $getById;
    private GetAllAplicacionesService $getAll;

    protected function setUp(): void
    {
        $this->repo = new InMemoryAplicacionRepository();
        $mapper = new AplicacionMapper();

        $this->create = new CreateAplicacionService($this->repo, $this->repo, $mapper);
        $this->update = new UpdateAplicacionService($this->repo, $this->repo, $this->repo, $mapper);
        $this->delete = new DeleteAplicacionService($this->repo, $this->repo);
        $this->getById = new GetAplicacionByIdService($this->repo, $mapper);
        $this->getAll = new GetAllAplicacionesService($this->repo, $mapper);
    }

    private function createCommand(
        string $nombre = 'Visual Studio Code',
        int $bits = 64,
        ?string $secundario = 'JavaScript',
        string $licencia = 'OPEN_SOURCE',
        float $precio = 0.0,
    ): CreateAplicacionCommand {
        return new CreateAplicacionCommand(
            $nombre,
            'Microsoft',
            'DESARROLLO',
            'TypeScript',
            $secundario,
            false,
            false,
            $bits,
            'MULTIPLATAFORMA',
            '4 GB de RAM',
            $licencia,
            $precio,
            'Editor de codigo.',
            'https://code.visualstudio.com',
            'soporte@ejemplo.com',
            95.5,
        );
    }

    private function updateCommand(string $id, string $nombre, float $precio = 0.0, string $licencia = 'OPEN_SOURCE'): UpdateAplicacionCommand
    {
        return new UpdateAplicacionCommand(
            $id,
            $nombre,
            'Microsoft',
            'DESARROLLO',
            'TypeScript',
            'JavaScript',
            false,
            false,
            64,
            'MULTIPLATAFORMA',
            '4 GB de RAM',
            $licencia,
            $precio,
            'Editor de codigo.',
            'https://code.visualstudio.com',
            'soporte@ejemplo.com',
            95.5,
        );
    }

    public function testCreatePersistsAndReturnsResponse(): void
    {
        $response = $this->create->execute($this->createCommand());

        $this->assertSame('Visual Studio Code', $response->nombre);
        $this->assertSame('OPEN_SOURCE', $response->licencia);
        $this->assertSame(0.0, $response->precio);
        $this->assertNotNull($this->repo->getById(AplicacionId::fromString($response->id)));
    }

    public function testCreateRejectsDuplicatedNameIgnoringCase(): void
    {
        $this->create->execute($this->createCommand());

        $this->expectException(AplicacionAlreadyExistsException::class);

        $this->create->execute($this->createCommand('visual studio code'));
    }

    public function testCreateAppliesCaseRules(): void
    {
        $reglas = [
            'bits invalidos' => $this->createCommand(bits: 16),
            'secundario igual al principal' => $this->createCommand(secundario: 'typescript'),
            'gratuita con precio' => $this->createCommand(licencia: 'GRATUITA', precio: 5.0),
            'comercial sin precio' => $this->createCommand(licencia: 'COMERCIAL', precio: 0.0),
        ];

        foreach ($reglas as $caso => $command) {
            try {
                $this->create->execute($command);
                $this->fail("Deberia rechazar: $caso");
            } catch (InvalidAplicacionException) {
                $this->assertCount(0, $this->getAll->execute(), $caso);
            }
        }
    }

    public function testUpdateChangesDataKeepingId(): void
    {
        $created = $this->create->execute($this->createCommand());

        $updated = $this->update->execute($this->updateCommand($created->id, 'VS Code Pro', 49.9, 'COMERCIAL'));

        $this->assertSame($created->id, $updated->id);
        $this->assertSame('VS Code Pro', $updated->nombre);
        $this->assertSame(49.9, $updated->precio);
    }

    public function testUpdateKeepingSameNameIsAllowed(): void
    {
        $created = $this->create->execute($this->createCommand());

        $updated = $this->update->execute($this->updateCommand($created->id, 'Visual Studio Code'));

        $this->assertSame('Visual Studio Code', $updated->nombre);
    }

    public function testUpdateCannotTakeAnotherAppsName(): void
    {
        $this->create->execute($this->createCommand());
        $other = $this->create->execute($this->createCommand('Otra App'));

        $this->expectException(AplicacionAlreadyExistsException::class);

        $this->update->execute($this->updateCommand($other->id, 'Visual Studio Code'));
    }

    public function testUpdateOfMissingAppFails(): void
    {
        $this->expectException(AplicacionNotFoundException::class);

        $this->update->execute($this->updateCommand(AplicacionId::generate()->value(), 'X App'));
    }

    public function testGetByIdGetAllAndDelete(): void
    {
        $created = $this->create->execute($this->createCommand());
        $this->create->execute($this->createCommand('Otra App'));

        $this->assertSame('Visual Studio Code', $this->getById->execute(new GetAplicacionByIdQuery($created->id))->nombre);
        $this->assertCount(2, $this->getAll->execute());

        $this->delete->execute(new DeleteAplicacionCommand($created->id));
        $this->assertCount(1, $this->getAll->execute());

        $this->expectException(AplicacionNotFoundException::class);
        $this->getById->execute(new GetAplicacionByIdQuery($created->id));
    }

    public function testDeleteOfMissingAppFails(): void
    {
        $this->expectException(AplicacionNotFoundException::class);

        $this->delete->execute(new DeleteAplicacionCommand(AplicacionId::generate()->value()));
    }
}
