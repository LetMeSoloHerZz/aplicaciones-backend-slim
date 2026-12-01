<?php

declare(strict_types=1);

namespace App\Domain\Ports\Out;

use App\Domain\ValueObjects\PasswordHash;
use App\Domain\ValueObjects\PlainPassword;

interface PasswordHasherPort
{
    public function hash(PlainPassword $plain): PasswordHash;

    public function verify(PlainPassword $plain, PasswordHash $hash): bool;
}
