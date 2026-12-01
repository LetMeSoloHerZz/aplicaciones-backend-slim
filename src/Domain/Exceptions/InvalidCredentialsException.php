<?php

declare(strict_types=1);

namespace App\Domain\Exceptions;

final class InvalidCredentialsException extends DomainRuleException
{
    public static function becauseCredentialsAreWrong(): self
    {
        // Mensaje unico: no revela si fallo el correo o la clave.
        return new self('Invalid email or password.');
    }

    public static function becauseUserIsInactive(): self
    {
        return new self('The user account is inactive.');
    }
}
