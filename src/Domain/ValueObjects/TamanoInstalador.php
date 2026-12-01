<?php

declare(strict_types=1);

namespace App\Domain\ValueObjects;

use App\Domain\Exceptions\InvalidAplicacionException;

/** Tamano del instalador en megabytes (mayor que cero). */
final readonly class TamanoInstalador
{
    private const MAX_MB = 99999999.99;

    private function __construct(private float $value)
    {
    }

    public static function fromNumeric(int|float|string $value): self
    {
        if (is_string($value)) {
            $value = trim($value);
        }

        if ($value === '' || !is_numeric($value)) {
            throw InvalidAplicacionException::becauseInstallerSizeIsInvalid((string) $value);
        }

        $number = round((float) $value, 2);

        if ($number <= 0 || $number > self::MAX_MB) {
            throw InvalidAplicacionException::becauseInstallerSizeIsInvalid((string) $value);
        }

        return new self($number);
    }

    public function value(): float
    {
        return $this->value;
    }
}
