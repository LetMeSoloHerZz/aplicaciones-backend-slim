<?php

declare(strict_types=1);

namespace App\Domain\ValueObjects;

use App\Domain\Constants\UserLimits;
use App\Domain\Exceptions\InvalidUserException;

final readonly class UserEmail
{
    private function __construct(private string $value)
    {
    }

    public static function fromString(string $value): self
    {
        $value = mb_strtolower(trim($value));

        if ($value === '') {
            throw InvalidUserException::becauseFieldIsEmpty('email');
        }

        if (mb_strlen($value) > UserLimits::EMAIL_MAX_LENGTH || filter_var($value, FILTER_VALIDATE_EMAIL) === false) {
            throw InvalidUserException::becauseEmailFormatIsInvalid($value);
        }

        return new self($value);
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
