<?php

declare(strict_types=1);

namespace App\Domain\Enums;

use App\Domain\Exceptions\InvalidAplicacionException;

enum Licencia: string
{
    case GRATUITA = 'GRATUITA';
    case OPEN_SOURCE = 'OPEN_SOURCE';
    case COMERCIAL = 'COMERCIAL';
    case SHAREWARE = 'SHAREWARE';
    case FREEMIUM = 'FREEMIUM';

    public static function fromInput(string $value): self
    {
        $licencia = self::tryFrom(strtoupper(trim($value)));

        if ($licencia === null) {
            throw InvalidAplicacionException::becauseValueIsNotAllowed('licencia', $value, self::values());
        }

        return $licencia;
    }

    /** GRATUITA y OPEN_SOURCE exigen precio 0. */
    public function requiresZeroPrice(): bool
    {
        return $this === self::GRATUITA || $this === self::OPEN_SOURCE;
    }

    /** COMERCIAL exige precio mayor que 0. */
    public function requiresPositivePrice(): bool
    {
        return $this === self::COMERCIAL;
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_map(static fn (self $case): string => $case->value, self::cases());
    }
}
