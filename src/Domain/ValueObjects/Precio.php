<?php

declare(strict_types=1);

namespace App\Domain\ValueObjects;

use App\Domain\Constants\AplicacionLimits;
use App\Domain\Exceptions\InvalidAplicacionException;

final readonly class Precio
{
    private function __construct(private float $value)
    {
    }

    public static function fromNumeric(int|float|string $value): self
    {
        if (is_string($value)) {
            $value = trim($value);
        }

        if ($value === '' || !is_numeric($value)) {
            throw InvalidAplicacionException::becausePriceIsInvalid((string) $value);
        }

        $number = round((float) $value, 2);

        if ($number < 0 || $number > AplicacionLimits::PRECIO_MAX) {
            throw InvalidAplicacionException::becausePriceIsInvalid((string) $value);
        }

        return new self($number);
    }

    public function value(): float
    {
        return $this->value;
    }

    public function isZero(): bool
    {
        return $this->value === 0.0;
    }
}
