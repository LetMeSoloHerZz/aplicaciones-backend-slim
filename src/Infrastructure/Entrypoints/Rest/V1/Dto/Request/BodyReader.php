<?php

declare(strict_types=1);

namespace App\Infrastructure\Entrypoints\Rest\V1\Dto\Request;

use App\Infrastructure\Entrypoints\Rest\V1\Errors\InvalidRequestException;

/**
 * Lee un cuerpo JSON ya decodificado comprobando presencia y TIPOS (no convierte
 * "64" en 64). Acumula todos los errores y los lanza juntos con assertValid().
 */
final class BodyReader
{
    /** @var list<string> */
    private array $errors = [];

    /** @param array<string, mixed> $data */
    private function __construct(private readonly array $data)
    {
    }

    public static function from(mixed $body): self
    {
        if (!is_array($body) || ($body !== [] && array_is_list($body))) {
            throw InvalidRequestException::becauseBodyIsNotAJsonObject();
        }

        return new self($body);
    }

    public function string(string $field): string
    {
        if (!$this->has($field)) {
            $this->errors[] = "$field is required";

            return '';
        }

        $value = $this->data[$field];

        if (!is_string($value)) {
            $this->errors[] = "$field must be a string";

            return '';
        }

        return $value;
    }

    public function stringOr(string $field, string $default): string
    {
        return $this->has($field) ? $this->string($field) : $default;
    }

    public function optionalString(string $field): ?string
    {
        if (!$this->has($field)) {
            return null;
        }

        $value = $this->data[$field];

        if (!is_string($value)) {
            $this->errors[] = "$field must be a string";

            return null;
        }

        return $value;
    }

    public function bool(string $field): bool
    {
        if (!$this->has($field)) {
            $this->errors[] = "$field is required";

            return false;
        }

        if (!is_bool($this->data[$field])) {
            $this->errors[] = "$field must be true or false";

            return false;
        }

        return $this->data[$field];
    }

    public function int(string $field): int
    {
        if (!$this->has($field)) {
            $this->errors[] = "$field is required";

            return 0;
        }

        if (!is_int($this->data[$field])) {
            $this->errors[] = "$field must be an integer";

            return 0;
        }

        return $this->data[$field];
    }

    public function number(string $field): int|float|string
    {
        if (!$this->has($field)) {
            $this->errors[] = "$field is required";

            return 0;
        }

        $value = $this->data[$field];

        if (is_bool($value) || !(is_int($value) || is_float($value) || (is_string($value) && is_numeric($value)))) {
            $this->errors[] = "$field must be a number";

            return 0;
        }

        return $value;
    }

    public function assertValid(): void
    {
        if ($this->errors !== []) {
            throw InvalidRequestException::becauseFieldsAreInvalid($this->errors);
        }
    }

    private function has(string $field): bool
    {
        return array_key_exists($field, $this->data) && $this->data[$field] !== null;
    }
}
