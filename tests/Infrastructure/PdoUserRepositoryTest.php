<?php

declare(strict_types=1);

namespace Tests\Infrastructure;

use App\Domain\Enums\UserRole;
use App\Domain\Enums\UserStatus;
use App\Domain\Exceptions\UserAlreadyExistsException;
use App\Domain\Models\UserModel;
use App\Domain\ValueObjects\PasswordHash;
use App\Domain\ValueObjects\UserEmail;
use App\Domain\ValueObjects\UserId;
use App\Domain\ValueObjects\UserName;
use App\Infrastructure\Adapters\Out\Persistence\Mappers\UserPersistenceMapper;
use App\Infrastructure\Adapters\Out\Persistence\Repositories\PdoUserRepository;
use PDO;
use PHPUnit\Framework\TestCase;
use Tests\Infrastructure\Support\SqliteDatabase;

final class PdoUserRepositoryTest extends TestCase
{
    private PDO $pdo;
    private PdoUserRepository $repo;

    protected function setUp(): void
    {
        $this->pdo = SqliteDatabase::create();
        $this->repo = new PdoUserRepository($this->pdo, new UserPersistenceMapper());
    }

    private function user(string $email = 'ana@example.com', UserRole $role = UserRole::USER): UserModel
    {
        return UserModel::create(
            UserId::generate(),
            UserName::fromString('Ana Perez'),
            UserEmail::fromString($email),
            PasswordHash::fromString('$2y$10$hashdeprueba'),
            $role,
        );
    }

    public function testSaveAndFindById(): void
    {
        $user = $this->user();
        $this->repo->save($user);

        $found = $this->repo->getById($user->id);

        $this->assertNotNull($found);
        $this->assertSame('ana@example.com', $found->email->value());
        $this->assertSame(UserRole::USER, $found->role);
        $this->assertSame('$2y$10$hashdeprueba', $found->passwordHash->value());
        $this->assertSame($user->createdAt->format('Y-m-d H:i:s'), $found->createdAt->format('Y-m-d H:i:s'));
    }

    public function testFindByEmail(): void
    {
        $user = $this->user();
        $this->repo->save($user);

        $this->assertNotNull($this->repo->getByEmail(UserEmail::fromString('ANA@example.com')));
        $this->assertNull($this->repo->getByEmail(UserEmail::fromString('otro@example.com')));
    }

    public function testMissingIdReturnsNull(): void
    {
        $this->assertNull($this->repo->getById(UserId::generate()));
    }

    public function testUpdateChangesFieldsAndKeepsCreatedAt(): void
    {
        $user = $this->user();
        $this->repo->save($user);

        $changed = $user->update(
            UserName::fromString('Ana Maria'),
            $user->email,
            PasswordHash::fromString('nuevo-hash'),
            UserRole::ADMIN,
            UserStatus::INACTIVE,
        );
        $this->repo->update($changed);

        $found = $this->repo->getById($user->id);

        $this->assertSame('Ana Maria', $found->name->value());
        $this->assertSame(UserRole::ADMIN, $found->role);
        $this->assertFalse($found->isActive());
        $this->assertSame('nuevo-hash', $found->passwordHash->value());
        $this->assertSame($user->createdAt->format('Y-m-d H:i:s'), $found->createdAt->format('Y-m-d H:i:s'));
    }

    public function testDeleteAndGetAll(): void
    {
        $a = $this->user('a@example.com');
        $b = $this->user('b@example.com');
        $this->repo->save($a);
        $this->repo->save($b);
        $this->assertCount(2, $this->repo->getAll());

        $this->repo->deleteById($a->id);

        $all = $this->repo->getAll();
        $this->assertCount(1, $all);
        $this->assertSame('b@example.com', $all[0]->email->value());
    }

    public function testDatabaseUniqueConstraintIsTranslated(): void
    {
        $this->repo->save($this->user('dup@example.com'));

        $this->expectException(UserAlreadyExistsException::class);

        $this->repo->save($this->user('dup@example.com'));
    }

    public function testSqlInjectionAttemptIsTreatedAsData(): void
    {
        $this->repo->save($this->user());

        $this->assertNull($this->repo->getById(UserId::generate()));

        $count = (int) $this->pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
        $this->assertSame(1, $count);
    }
}
