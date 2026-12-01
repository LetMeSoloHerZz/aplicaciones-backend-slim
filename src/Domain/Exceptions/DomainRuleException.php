<?php

declare(strict_types=1);

namespace App\Domain\Exceptions;

use RuntimeException;

/**
 * Base de todas las excepciones del dominio. Sin dependencias de HTTP ni del framework.
 */
abstract class DomainRuleException extends RuntimeException
{
}
