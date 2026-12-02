<?php

declare(strict_types=1);

namespace App\Infrastructure\Adapters\Out\Security;

use App\Domain\Ports\Out\PasswordHasherPort;
use App\Domain\ValueObjects\PasswordHash;
use App\Domain\ValueObjects\PlainPassword;
use RuntimeException;

/** Hash con bcrypt (password_hash). La clave admite maximo 72 bytes, validado en el dominio. */
final class BcryptPasswordHasher implements PasswordHasherPort
{
    public function __construct(private readonly int $cost = 10)
    {
    }

    public function hash(PlainPassword $plain): PasswordHash
    {
        $hash = password_hash($plain->value(), PASSWORD_BCRYPT, ['cost' => $this->cost]);

        if (!is_string($hash)) {
            throw new RuntimeException('No se pudo generar el hash de la clave.');
        }

        return PasswordHash::fromString($hash);
    }

    public function verify(PlainPassword $plain, PasswordHash $hash): bool
    {
        return password_verify($plain->value(), $hash->value());
    }
}
