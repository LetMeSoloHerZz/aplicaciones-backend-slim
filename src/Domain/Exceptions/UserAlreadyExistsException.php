<?php

declare(strict_types=1);

namespace App\Domain\Exceptions;

final class UserAlreadyExistsException extends DomainRuleException
{
    public static function becauseEmailAlreadyExists(string $email): self
    {
        return new self("A user with the email {$email} already exists.");
    }
}
