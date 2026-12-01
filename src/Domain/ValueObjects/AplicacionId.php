<?php

declare(strict_types=1);

namespace App\Domain\ValueObjects;

use App\Common\Uuid;
use App\Domain\Exceptions\InvalidAplicacionException;

final readonly class AplicacionId
{
    private function __construct(private string $value)
    {
    }

    public static function generate(): self
    {
        return new self(Uuid::v4());
    }

    public static function fromString(string $value): self
    {
        $value = trim($value);

        if ($value === '') {
            throw InvalidAplicacionException::becauseFieldIsEmpty('id');
        }

        if (!Uuid::isValid($value)) {
            throw InvalidAplicacionException::becauseIdFormatIsInvalid($value);
        }

        return new self(strtolower($value));
    }

    public function value(): string
    {
        return $this->value;
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }
}
