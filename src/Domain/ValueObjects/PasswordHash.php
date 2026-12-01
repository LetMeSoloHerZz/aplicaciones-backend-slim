<?php

declare(strict_types=1);

namespace App\Domain\ValueObjects;

use App\Domain\Exceptions\InvalidUserException;

final readonly class PasswordHash
{
    private function __construct(private string $value)
    {
    }

    public static function fromString(string $value): self
    {
        if (trim($value) === '') {
            throw InvalidUserException::becauseFieldIsEmpty('passwordHash');
        }

        return new self($value);
    }

    public function value(): string
    {
        return $this->value;
    }

    public function __debugInfo(): array
    {
        return ['value' => '***'];
    }
}
