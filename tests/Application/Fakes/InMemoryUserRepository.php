<?php

declare(strict_types=1);

namespace Tests\Application\Fakes;

use App\Domain\Models\UserModel;
use App\Domain\Ports\Out\DeleteUserPort;
use App\Domain\Ports\Out\GetAllUsersPort;
use App\Domain\Ports\Out\GetUserByEmailPort;
use App\Domain\Ports\Out\GetUserByIdPort;
use App\Domain\Ports\Out\SaveUserPort;
use App\Domain\Ports\Out\UpdateUserPort;
use App\Domain\ValueObjects\UserEmail;
use App\Domain\ValueObjects\UserId;

/** Doble de prueba que implementa todos los puertos de salida de usuario. */
final class InMemoryUserRepository implements
    SaveUserPort,
    UpdateUserPort,
    DeleteUserPort,
    GetUserByIdPort,
    GetUserByEmailPort,
    GetAllUsersPort
{
    /** @var array<string, UserModel> */
    private array $users = [];

    public function save(UserModel $user): UserModel
    {
        $this->users[$user->id->value()] = $user;

        return $user;
    }

    public function update(UserModel $user): UserModel
    {
        $this->users[$user->id->value()] = $user;

        return $user;
    }

    public function deleteById(UserId $id): void
    {
        unset($this->users[$id->value()]);
    }

    public function getById(UserId $id): ?UserModel
    {
        return $this->users[$id->value()] ?? null;
    }

    public function getByEmail(UserEmail $email): ?UserModel
    {
        foreach ($this->users as $user) {
            if ($user->email->equals($email)) {
                return $user;
            }
        }

        return null;
    }

    public function getAll(): array
    {
        return array_values($this->users);
    }
}
