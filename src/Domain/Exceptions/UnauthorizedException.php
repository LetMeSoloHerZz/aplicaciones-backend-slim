<?php

declare(strict_types=1);

namespace App\Domain\Exceptions;

/** Falta el token o es invalido o expiro (HTTP 401 en el entrypoint). */
final class UnauthorizedException extends DomainRuleException
{
    public static function becauseTokenIsMissing(): self
    {
        return new self('Authentication required: send the header Authorization: Bearer <token>.');
    }

    public static function becauseTokenIsInvalid(): self
    {
        return new self('The token is invalid or has expired.');
    }
}
