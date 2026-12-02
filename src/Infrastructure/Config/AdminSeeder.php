<?php

declare(strict_types=1);

namespace App\Infrastructure\Config;

use App\Application\Dto\Command\CreateUserCommand;
use App\Domain\Exceptions\UserAlreadyExistsException;

/**
 * Crea un administrador si no existe (idempotente). Las credenciales llegan por
 * parametro (variables de entorno), nunca viven en el repositorio.
 */
final class AdminSeeder
{
    public function __construct(private readonly Services $services)
    {
    }

    /** @return bool true si lo creo, false si ya existia */
    public function seed(string $name, string $email, string $password): bool
    {
        try {
            $this->services->createUser->execute(new CreateUserCommand($name, $email, $password, 'ADMIN', 'ACTIVE'));
        } catch (UserAlreadyExistsException) {
            return false;
        }

        return true;
    }
}
