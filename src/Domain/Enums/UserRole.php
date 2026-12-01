<?php

declare(strict_types=1);

namespace App\Domain\Enums;

use App\Domain\Exceptions\InvalidUserException;

enum UserRole: string
{
    case ADMIN = 'ADMIN';
    case USER = 'USER';

    public static function fromInput(string $value): self
    {
        $role = self::tryFrom(strtoupper(trim($value)));

        if ($role === null) {
            throw InvalidUserException::becauseRoleIsInvalid($value);
        }

        return $role;
    }

    public function isAdmin(): bool
    {
        return $this === self::ADMIN;
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_map(static fn (self $case): string => $case->value, self::cases());
    }
}
