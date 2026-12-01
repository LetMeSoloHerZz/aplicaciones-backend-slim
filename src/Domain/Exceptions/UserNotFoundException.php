<?php

declare(strict_types=1);

namespace App\Domain\Exceptions;

final class UserNotFoundException extends DomainRuleException
{
    public static function becauseIdWasNotFound(string $id): self
    {
        return new self("The user with id {$id} was not found.");
    }
}
