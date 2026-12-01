<?php

declare(strict_types=1);

namespace App\Domain\Constants;

final class UserLimits
{
    public const NAME_MIN_LENGTH = 2;
    public const NAME_MAX_LENGTH = 100;
    public const EMAIL_MAX_LENGTH = 150;
    public const PASSWORD_MIN_LENGTH = 8;
    // bcrypt solo usa los primeros 72 bytes de la clave.
    public const PASSWORD_MAX_LENGTH = 72;

    private function __construct()
    {
    }
}
