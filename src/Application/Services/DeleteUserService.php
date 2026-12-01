<?php

declare(strict_types=1);

namespace App\Application\Services;

use App\Application\Dto\Command\DeleteUserCommand;
use App\Application\Ports\In\DeleteUserUseCase;
use App\Domain\Exceptions\UserNotFoundException;
use App\Domain\Ports\Out\DeleteUserPort;
use App\Domain\Ports\Out\GetUserByIdPort;
use App\Domain\ValueObjects\UserId;

final class DeleteUserService implements DeleteUserUseCase
{
    public function __construct(
        private readonly GetUserByIdPort $getUserById,
        private readonly DeleteUserPort $deleteUser,
    ) {
    }

    public function execute(DeleteUserCommand $command): void
    {
        $id = UserId::fromString($command->id);

        if ($this->getUserById->getById($id) === null) {
            throw UserNotFoundException::becauseIdWasNotFound($id->value());
        }

        $this->deleteUser->deleteById($id);
    }
}
