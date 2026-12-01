<?php

declare(strict_types=1);

namespace App\Domain\Exceptions;

use App\Domain\Constants\UserLimits;

final class InvalidUserException extends DomainRuleException
{
    public static function becauseFieldIsEmpty(string $field): self
    {
        return new self("The field {$field} must not be empty.");
    }

    public static function becauseNameLengthIsInvalid(): self
    {
        return new self(sprintf(
            'The name must contain between %d and %d characters.',
            UserLimits::NAME_MIN_LENGTH,
            UserLimits::NAME_MAX_LENGTH
        ));
    }

    public static function becauseIdFormatIsInvalid(string $value): self
    {
        return new self("The user id {$value} is not a valid UUID.");
    }

    public static function becauseEmailFormatIsInvalid(string $value): self
    {
        return new self("The email {$value} does not have a valid format.");
    }

    public static function becausePasswordIsWeak(): self
    {
        return new self(sprintf(
            'The password must contain between %d and %d characters, with uppercase, lowercase and a number.',
            UserLimits::PASSWORD_MIN_LENGTH,
            UserLimits::PASSWORD_MAX_LENGTH
        ));
    }

    public static function becauseRoleIsInvalid(string $value): self
    {
        return new self("The role {$value} is not valid. Allowed values: ADMIN, USER.");
    }

    public static function becauseStatusIsInvalid(string $value): self
    {
        return new self("The status {$value} is not valid. Allowed values: ACTIVE, INACTIVE.");
    }
}
