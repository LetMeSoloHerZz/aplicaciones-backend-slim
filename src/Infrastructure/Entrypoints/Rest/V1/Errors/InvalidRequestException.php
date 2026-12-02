<?php

declare(strict_types=1);

namespace App\Infrastructure\Entrypoints\Rest\V1\Errors;

use RuntimeException;

/** El cuerpo de la peticion HTTP no tiene la forma esperada (JSON, tipos, campos obligatorios). */
final class InvalidRequestException extends RuntimeException
{
    /** @param list<string> $errors */
    private function __construct(string $message, private readonly array $errors)
    {
        parent::__construct($message);
    }

    public static function becauseBodyIsNotAJsonObject(): self
    {
        return new self('The request body must be a JSON object.', []);
    }

    /** @param list<string> $errors */
    public static function becauseFieldsAreInvalid(array $errors): self
    {
        return new self('The request body is not valid.', $errors);
    }

    /** @return list<string> */
    public function errors(): array
    {
        return $this->errors;
    }
}
