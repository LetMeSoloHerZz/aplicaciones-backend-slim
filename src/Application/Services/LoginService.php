<?php

declare(strict_types=1);

namespace App\Application\Services;

use App\Application\Dto\Command\LoginCommand;
use App\Application\Dto\Response\LoginResponse;
use App\Application\Mappers\UserMapper;
use App\Application\Ports\In\LoginUseCase;
use App\Domain\Exceptions\InvalidCredentialsException;
use App\Domain\Exceptions\InvalidUserException;
use App\Domain\Ports\Out\GetUserByEmailPort;
use App\Domain\Ports\Out\PasswordHasherPort;
use App\Domain\Ports\Out\TokenIssuerPort;
use App\Domain\ValueObjects\PlainPassword;
use App\Domain\ValueObjects\UserEmail;

final class LoginService implements LoginUseCase
{
    public function __construct(
        private readonly GetUserByEmailPort $getUserByEmail,
        private readonly PasswordHasherPort $passwordHasher,
        private readonly TokenIssuerPort $tokenIssuer,
        private readonly UserMapper $mapper,
    ) {
    }

    public function execute(LoginCommand $command): LoginResponse
    {
        $password = PlainPassword::forLogin($command->password);

        try {
            $email = UserEmail::fromString($command->email);
        } catch (InvalidUserException) {
            // Un email mal formado no debe revelar nada: mismo error que una clave incorrecta.
            throw InvalidCredentialsException::becauseCredentialsAreWrong();
        }

        $user = $this->getUserByEmail->getByEmail($email);

        if ($user === null) {
            // Se calcula un hash igualmente para que el tiempo de respuesta no
            // delate si el correo existe o no.
            $this->passwordHasher->hash($password);

            throw InvalidCredentialsException::becauseCredentialsAreWrong();
        }

        if (!$this->passwordHasher->verify($password, $user->passwordHash)) {
            throw InvalidCredentialsException::becauseCredentialsAreWrong();
        }

        if (!$user->isActive()) {
            throw InvalidCredentialsException::becauseUserIsInactive();
        }

        $token = $this->tokenIssuer->issueFor($user);

        return new LoginResponse(
            $token->value,
            'Bearer',
            $token->expiresInSeconds,
            $this->mapper->toResponse($user),
        );
    }
}
