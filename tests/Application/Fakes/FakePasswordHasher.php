<?php

declare(strict_types=1);

namespace Tests\Application\Fakes;

use App\Domain\Ports\Out\PasswordHasherPort;
use App\Domain\ValueObjects\PasswordHash;
use App\Domain\ValueObjects\PlainPassword;

final class FakePasswordHasher implements PasswordHasherPort
{
    public function hash(PlainPassword $plain): PasswordHash
    {
        return PasswordHash::fromString('hashed:' . $plain->value());
    }

    public function verify(PlainPassword $plain, PasswordHash $hash): bool
    {
        return $hash->value() === 'hashed:' . $plain->value();
    }
}
