<?php

declare(strict_types=1);

namespace App\Domain\Exceptions;

final class AplicacionAlreadyExistsException extends DomainRuleException
{
    public static function becauseNombreAlreadyExists(string $nombre): self
    {
        return new self("An application named {$nombre} already exists.");
    }
}
