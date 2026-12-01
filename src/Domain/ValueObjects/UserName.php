<?php

declare(strict_types=1);

namespace App\Domain\ValueObjects;

use App\Domain\Constants\UserLimits;
use App\Domain\Exceptions\InvalidUserException;

final readonly class UserName
{
    private function __construct(private string $value)
    {
    }

    public static function fromString(string $value): self
    {
        $value = trim($value);

        if ($value === '') {
            throw InvalidUserException::becauseFieldIsEmpty('name');
        }

        $length = mb_strlen($value);

        if ($length < UserLimits::NAME_MIN_LENGTH || $length > UserLimits::NAME_MAX_LENGTH) {
            throw InvalidUserException::becauseNameLengthIsInvalid();
        }

        return new self($value);
    }

    public function value(): string
    {
        return $this->value;
    }
}
