<?php

declare(strict_types=1);

namespace App\Domain\Enums;

use App\Domain\Exceptions\InvalidUserException;

enum UserStatus: string
{
    case ACTIVE = 'ACTIVE';
    case INACTIVE = 'INACTIVE';

    public static function fromInput(string $value): self
    {
        $status = self::tryFrom(strtoupper(trim($value)));

        if ($status === null) {
            throw InvalidUserException::becauseStatusIsInvalid($value);
        }

        return $status;
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_map(static fn (self $case): string => $case->value, self::cases());
    }
}
