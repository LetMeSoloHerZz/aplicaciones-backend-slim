<?php

declare(strict_types=1);

namespace App\Domain\ValueObjects;

use App\Domain\Constants\AplicacionLimits;
use App\Domain\Exceptions\InvalidAplicacionException;

final readonly class AplicacionCorreo
{
    private function __construct(private string $value)
    {
    }

    public static function fromString(string $value): self
    {
        $value = mb_strtolower(trim($value));

        if ($value === '') {
            throw InvalidAplicacionException::becauseFieldIsEmpty('correo');
        }

        if (mb_strlen($value) > AplicacionLimits::CORREO_MAX_LENGTH || filter_var($value, FILTER_VALIDATE_EMAIL) === false) {
            throw InvalidAplicacionException::becauseEmailFormatIsInvalid($value);
        }

        return new self($value);
    }

    public function value(): string
    {
        return $this->value;
    }
}
