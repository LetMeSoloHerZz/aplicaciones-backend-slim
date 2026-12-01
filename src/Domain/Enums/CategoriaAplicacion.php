<?php

declare(strict_types=1);

namespace App\Domain\Enums;

use App\Domain\Exceptions\InvalidAplicacionException;

enum CategoriaAplicacion: string
{
    case EDUCACION = 'EDUCACION';
    case PRODUCTIVIDAD = 'PRODUCTIVIDAD';
    case JUEGOS = 'JUEGOS';
    case UTILIDADES = 'UTILIDADES';
    case DESARROLLO = 'DESARROLLO';
    case COMUNICACION = 'COMUNICACION';
    case MULTIMEDIA = 'MULTIMEDIA';
    case OTRA = 'OTRA';

    public static function fromInput(string $value): self
    {
        $categoria = self::tryFrom(strtoupper(trim($value)));

        if ($categoria === null) {
            throw InvalidAplicacionException::becauseValueIsNotAllowed('categoria', $value, self::values());
        }

        return $categoria;
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_map(static fn (self $case): string => $case->value, self::cases());
    }
}
