<?php

declare(strict_types=1);

namespace App\Domain\Exceptions;

/** El usuario esta autenticado pero su rol no permite la operacion (HTTP 403). */
final class ForbiddenException extends DomainRuleException
{
    public static function becauseRoleIsNotAllowed(string $role): self
    {
        return new self("The role {$role} is not allowed to perform this operation.");
    }
}
