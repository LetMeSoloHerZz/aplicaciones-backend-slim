<?php

declare(strict_types=1);

namespace Tests\Application;

use App\Application\Dto\Command\CreateUserCommand;
use App\Application\Dto\Command\DeleteUserCommand;
use App\Application\Dto\Command\UpdateUserCommand;
use App\Application\Dto\Query\GetUserByIdQuery;
use App\Application\Mappers\UserMapper;
use App\Application\Services\CreateUserService;
use App\Application\Services\DeleteUserService;
use App\Application\Services\GetAllUsersService;
use App\Application\Services\GetUserByIdService;
use App\Application\Services\UpdateUserService;
use App\Domain\Exceptions\InvalidUserException;
use App\Domain\Exceptions\UserAlreadyExistsException;
use App\Domain\Exceptions\UserNotFoundException;
use App\Domain\ValueObjects\UserId;
use PHPUnit\Framework\TestCase;
use Tests\Application\Fakes\FakePasswordHasher;
use Tests\Application\Fakes\InMemoryUserRepository;

final class UserServicesTest extends TestCase
{
    private InMemoryUserRepository $users;
    private CreateUserService $create;
    private UpdateUserService $update;
    private DeleteUserService $delete;
    private GetUserByIdService $getById;
    private GetAllUsersService $getAll;

    protected function setUp(): void
    {
        $this->users = new InMemoryUserRepository();
        $hasher = new FakePasswordHasher();
        $mapper = new UserMapper();

        $this->create = new CreateUserService($this->users, $this->users, $hasher, $mapper);
        $this->update = new UpdateUserService($this->users, $this->users, $this->users, $hasher, $mapper);
        $this->delete = new DeleteUserService($this->users, $this->users);
        $this->getById = new GetUserByIdService($this->users, $mapper);
        $this->getAll = new GetAllUsersService($this->users, $mapper);
    }

    public function testCreateStoresHashNeverThePlainPassword(): void
    {
        $response = $this->create->execute(new CreateUserCommand('Ana Perez', 'Ana@Example.com', 'Secreta123'));

        $stored = $this->users->getById(UserId::fromString($response->id));

        $this->assertNotNull($stored);
        $this->assertSame('ana@example.com', $response->email);
        $this->assertSame('USER', $response->role);
        $this->assertSame('hashed:Secreta123', $stored->passwordHash->value());
        $this->assertFalse(property_exists($response, 'passwordHash'));
    }

    public function testCreateRejectsDuplicatedEmail(): void
    {
        $this->create->execute(new CreateUserCommand('Ana Perez', 'ana@example.com', 'Secreta123'));

        $this->expectException(UserAlreadyExistsException::class);

        $this->create->execute(new CreateUserCommand('Otra Ana', 'ANA@example.com', 'Secreta123'));
    }

    public function testCreateRejectsWeakPassword(): void
    {
        $this->expectException(InvalidUserException::class);

        $this->create->execute(new CreateUserCommand('Ana Perez', 'ana@example.com', 'corta'));
    }

    public function testCreateRejectsUnknownRole(): void
    {
        $this->expectException(InvalidUserException::class);

        $this->create->execute(new CreateUserCommand('Ana Perez', 'ana@example.com', 'Secreta123', 'ROOT'));
    }

    public function testUpdateChangesDataAndKeepsPasswordWhenNull(): void
    {
        $created = $this->create->execute(new CreateUserCommand('Ana Perez', 'ana@example.com', 'Secreta123'));

        $updated = $this->update->execute(
            new UpdateUserCommand($created->id, 'Ana Maria', 'ana@example.com', null, 'ADMIN', 'ACTIVE')
        );

        $stored = $this->users->getById(UserId::fromString($created->id));

        $this->assertSame('Ana Maria', $updated->name);
        $this->assertSame('ADMIN', $updated->role);
        $this->assertSame('hashed:Secreta123', $stored->passwordHash->value());
    }

    public function testUpdateReplacesPasswordWhenProvided(): void
    {
        $created = $this->create->execute(new CreateUserCommand('Ana Perez', 'ana@example.com', 'Secreta123'));

        $this->update->execute(
            new UpdateUserCommand($created->id, 'Ana Perez', 'ana@example.com', 'NuevaClave9', 'USER', 'ACTIVE')
        );

        $stored = $this->users->getById(UserId::fromString($created->id));

        $this->assertSame('hashed:NuevaClave9', $stored->passwordHash->value());
    }

    public function testUpdateCannotTakeAnotherUsersEmail(): void
    {
        $this->create->execute(new CreateUserCommand('Ana Perez', 'ana@example.com', 'Secreta123'));
        $luis = $this->create->execute(new CreateUserCommand('Luis Gomez', 'luis@example.com', 'Secreta123'));

        $this->expectException(UserAlreadyExistsException::class);

        $this->update->execute(
            new UpdateUserCommand($luis->id, 'Luis Gomez', 'ana@example.com', null, 'USER', 'ACTIVE')
        );
    }

    public function testUpdateOfMissingUserFails(): void
    {
        $this->expectException(UserNotFoundException::class);

        $this->update->execute(
            new UpdateUserCommand(UserId::generate()->value(), 'Ana Perez', 'ana@example.com', null, 'USER', 'ACTIVE')
        );
    }

    public function testGetByIdAndGetAll(): void
    {
        $created = $this->create->execute(new CreateUserCommand('Ana Perez', 'ana@example.com', 'Secreta123'));
        $this->create->execute(new CreateUserCommand('Luis Gomez', 'luis@example.com', 'Secreta123'));

        $this->assertSame('Ana Perez', $this->getById->execute(new GetUserByIdQuery($created->id))->name);
        $this->assertCount(2, $this->getAll->execute());
    }

    public function testGetByIdOfMissingUserFails(): void
    {
        $this->expectException(UserNotFoundException::class);

        $this->getById->execute(new GetUserByIdQuery(UserId::generate()->value()));
    }

    public function testDeleteRemovesUserAndFailsWhenMissing(): void
    {
        $created = $this->create->execute(new CreateUserCommand('Ana Perez', 'ana@example.com', 'Secreta123'));

        $this->delete->execute(new DeleteUserCommand($created->id));
        $this->assertCount(0, $this->getAll->execute());

        $this->expectException(UserNotFoundException::class);
        $this->delete->execute(new DeleteUserCommand($created->id));
    }
}
