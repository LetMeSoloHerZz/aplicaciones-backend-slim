<?php

declare(strict_types=1);

namespace App\Domain\Enums;

use App\Domain\Exceptions\InvalidAplicacionException;

enum SistemaOperativo: string
{
    case WINDOWS = 'WINDOWS';
    case LINUX = 'LINUX';
    case MACOS = 'MACOS';
    case ANDROID = 'ANDROID';
    case IOS = 'IOS';
    case MULTIPLATAFORMA = 'MULTIPLATAFORMA';

    public static function fromInput(string $value): self
    {
        $so = self::tryFrom(strtoupper(trim($value)));

        if ($so === null) {
            throw InvalidAplicacionException::becauseValueIsNotAllowed('sistemaOperativo', $value, self::values());
        }

        return $so;
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_map(static fn (self $case): string => $case->value, self::cases());
    }
}
