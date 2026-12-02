<?php

declare(strict_types=1);

namespace App\Infrastructure\Adapters\Out\Persistence\Repositories;

use App\Domain\Exceptions\UserAlreadyExistsException;
use App\Domain\Models\UserModel;
use App\Domain\Ports\Out\DeleteUserPort;
use App\Domain\Ports\Out\GetAllUsersPort;
use App\Domain\Ports\Out\GetUserByEmailPort;
use App\Domain\Ports\Out\GetUserByIdPort;
use App\Domain\Ports\Out\SaveUserPort;
use App\Domain\Ports\Out\UpdateUserPort;
use App\Domain\ValueObjects\UserEmail;
use App\Domain\ValueObjects\UserId;
use App\Infrastructure\Adapters\Out\Persistence\Entities\UserEntity;
use App\Infrastructure\Adapters\Out\Persistence\Mappers\UserPersistenceMapper;
use PDO;
use PDOException;

/** Adaptador de salida: implementa los puertos de usuario sobre PDO (sentencias preparadas). */
final class PdoUserRepository implements
    SaveUserPort,
    UpdateUserPort,
    DeleteUserPort,
    GetUserByIdPort,
    GetUserByEmailPort,
    GetAllUsersPort
{
    private const COLUMNS = 'id, name, email, password_hash, role, status, created_at, updated_at';

    public function __construct(
        private readonly PDO $pdo,
        private readonly UserPersistenceMapper $mapper,
    ) {
    }

    public function save(UserModel $user): UserModel
    {
        $entity = $this->mapper->toEntity($user);

        $statement = $this->pdo->prepare(
            'INSERT INTO users (' . self::COLUMNS . ') VALUES '
            . '(:id, :name, :email, :password_hash, :role, :status, :created_at, :updated_at)'
        );

        try {
            $statement->execute($entity->toParams());
        } catch (PDOException $e) {
            throw $this->translate($e, $entity);
        }

        return $user;
    }

    public function update(UserModel $user): UserModel
    {
        $entity = $this->mapper->toEntity($user);

        $statement = $this->pdo->prepare(
            'UPDATE users SET name = :name, email = :email, password_hash = :password_hash, '
            . 'role = :role, status = :status, updated_at = :updated_at WHERE id = :id'
        );

        $params = $entity->toParams();
        unset($params['created_at']);

        try {
            $statement->execute($params);
        } catch (PDOException $e) {
            throw $this->translate($e, $entity);
        }

        return $user;
    }

    public function deleteById(UserId $id): void
    {
        $statement = $this->pdo->prepare('DELETE FROM users WHERE id = :id');
        $statement->execute(['id' => $id->value()]);
    }

    public function getById(UserId $id): ?UserModel
    {
        $statement = $this->pdo->prepare('SELECT ' . self::COLUMNS . ' FROM users WHERE id = :id');
        $statement->execute(['id' => $id->value()]);

        return $this->hydrateOne($statement->fetch());
    }

    public function getByEmail(UserEmail $email): ?UserModel
    {
        $statement = $this->pdo->prepare('SELECT ' . self::COLUMNS . ' FROM users WHERE email = :email');
        $statement->execute(['email' => $email->value()]);

        return $this->hydrateOne($statement->fetch());
    }

    public function getAll(): array
    {
        $rows = $this->pdo
            ->query('SELECT ' . self::COLUMNS . ' FROM users ORDER BY created_at, email')
            ->fetchAll();

        return array_map(
            fn (array $row): UserModel => $this->mapper->toModel(UserEntity::fromRow($row)),
            $rows,
        );
    }

    private function hydrateOne(mixed $row): ?UserModel
    {
        if (!is_array($row)) {
            return null;
        }

        return $this->mapper->toModel(UserEntity::fromRow($row));
    }

    /** La restriccion UNIQUE de la BD es la ultima defensa ante dos peticiones simultaneas. */
    private function translate(PDOException $e, UserEntity $entity): \Throwable
    {
        if ((string) $e->getCode() === '23000') {
            return UserAlreadyExistsException::becauseEmailAlreadyExists($entity->email);
        }

        return $e;
    }
}
