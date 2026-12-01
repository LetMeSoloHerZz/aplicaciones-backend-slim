<?php

declare(strict_types=1);

namespace App\Domain\Exceptions;

final class AplicacionNotFoundException extends DomainRuleException
{
    public static function becauseIdWasNotFound(string $id): self
    {
        return new self("The application with id {$id} was not found.");
    }
}
