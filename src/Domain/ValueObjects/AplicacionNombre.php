<?php

declare(strict_types=1);

namespace App\Domain\ValueObjects;

use App\Domain\Constants\AplicacionLimits;
use App\Domain\Exceptions\InvalidAplicacionException;

final readonly class AplicacionNombre
{
    private function __construct(private string $value)
    {
    }

    public static function fromString(string $value): self
    {
        $value = trim($value);

        if ($value === '') {
            throw InvalidAplicacionException::becauseFieldIsEmpty('nombre');
        }

        $length = mb_strlen($value);

        if ($length < AplicacionLimits::NOMBRE_MIN_LENGTH) {
            throw InvalidAplicacionException::becauseFieldIsTooShort('nombre', AplicacionLimits::NOMBRE_MIN_LENGTH);
        }

        if ($length > AplicacionLimits::NOMBRE_MAX_LENGTH) {
            throw InvalidAplicacionException::becauseFieldIsTooLong('nombre', AplicacionLimits::NOMBRE_MAX_LENGTH);
        }

        return new self($value);
    }

    public function value(): string
    {
        return $this->value;
    }
}
