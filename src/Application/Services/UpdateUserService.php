<?php

declare(strict_types=1);

namespace App\Application\Services;

use App\Application\Dto\Command\UpdateUserCommand;
use App\Application\Dto\Response\UserResponse;
use App\Application\Mappers\UserMapper;
use App\Application\Ports\In\UpdateUserUseCase;
use App\Domain\Enums\UserRole;
use App\Domain\Enums\UserStatus;
use App\Domain\Exceptions\UserAlreadyExistsException;
use App\Domain\Exceptions\UserNotFoundException;
use App\Domain\Ports\Out\GetUserByEmailPort;
use App\Domain\Ports\Out\GetUserByIdPort;
use App\Domain\Ports\Out\PasswordHasherPort;
use App\Domain\Ports\Out\UpdateUserPort;
use App\Domain\ValueObjects\PlainPassword;
use App\Domain\ValueObjects\UserEmail;
use App\Domain\ValueObjects\UserId;
use App\Domain\ValueObjects\UserName;

final class UpdateUserService implements UpdateUserUseCase
{
    public function __construct(
        private readonly GetUserByIdPort $getUserById,
        private readonly GetUserByEmailPort $getUserByEmail,
        private readonly UpdateUserPort $updateUser,
        private readonly PasswordHasherPort $passwordHasher,
        private readonly UserMapper $mapper,
    ) {
    }

    public function execute(UpdateUserCommand $command): UserResponse
    {
        $id = UserId::fromString($command->id);
        $current = $this->getUserById->getById($id);

        if ($current === null) {
            throw UserNotFoundException::becauseIdWasNotFound($id->value());
        }

        $name = UserName::fromString($command->name);
        $email = UserEmail::fromString($command->email);
        $role = UserRole::fromInput($command->role);
        $status = UserStatus::fromInput($command->status);

        $sameEmailOwner = $this->getUserByEmail->getByEmail($email);
        if ($sameEmailOwner !== null && !$sameEmailOwner->id->equals($id)) {
            throw UserAlreadyExistsException::becauseEmailAlreadyExists($email->value());
        }

        $newHash = $command->password === null
            ? null
            : $this->passwordHasher->hash(PlainPassword::fromString($command->password));

        $updated = $current->update($name, $email, $newHash, $role, $status);

        return $this->mapper->toResponse($this->updateUser->update($updated));
    }
}
