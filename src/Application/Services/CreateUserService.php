<?php

declare(strict_types=1);

namespace App\Application\Services;

use App\Application\Dto\Command\CreateUserCommand;
use App\Application\Dto\Response\UserResponse;
use App\Application\Mappers\UserMapper;
use App\Application\Ports\In\CreateUserUseCase;
use App\Domain\Enums\UserRole;
use App\Domain\Enums\UserStatus;
use App\Domain\Exceptions\UserAlreadyExistsException;
use App\Domain\Models\UserModel;
use App\Domain\Ports\Out\GetUserByEmailPort;
use App\Domain\Ports\Out\PasswordHasherPort;
use App\Domain\Ports\Out\SaveUserPort;
use App\Domain\ValueObjects\PlainPassword;
use App\Domain\ValueObjects\UserEmail;
use App\Domain\ValueObjects\UserId;
use App\Domain\ValueObjects\UserName;

final class CreateUserService implements CreateUserUseCase
{
    public function __construct(
        private readonly GetUserByEmailPort $getUserByEmail,
        private readonly SaveUserPort $saveUser,
        private readonly PasswordHasherPort $passwordHasher,
        private readonly UserMapper $mapper,
    ) {
    }

    public function execute(CreateUserCommand $command): UserResponse
    {
        $name = UserName::fromString($command->name);
        $email = UserEmail::fromString($command->email);
        $password = PlainPassword::fromString($command->password);
        $role = UserRole::fromInput($command->role);
        $status = UserStatus::fromInput($command->status);

        if ($this->getUserByEmail->getByEmail($email) !== null) {
            throw UserAlreadyExistsException::becauseEmailAlreadyExists($email->value());
        }

        $user = UserModel::create(
            UserId::generate(),
            $name,
            $email,
            $this->passwordHasher->hash($password),
            $role,
            $status,
        );

        return $this->mapper->toResponse($this->saveUser->save($user));
    }
}
