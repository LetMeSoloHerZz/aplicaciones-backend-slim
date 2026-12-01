<?php

declare(strict_types=1);

namespace App\Domain\ValueObjects;

use App\Domain\Constants\AplicacionLimits;
use App\Domain\Exceptions\InvalidAplicacionException;

final readonly class AplicacionWeb
{
    private function __construct(private string $value)
    {
    }

    /** Devuelve null si el valor viene vacio (la web es opcional). */
    public static function fromNullable(?string $value): ?self
    {
        if ($value === null || trim($value) === '') {
            return null;
        }

        $value = trim($value);

        $scheme = parse_url($value, PHP_URL_SCHEME);
        $host = parse_url($value, PHP_URL_HOST);

        $isValid = mb_strlen($value) <= AplicacionLimits::WEB_MAX_LENGTH
            && filter_var($value, FILTER_VALIDATE_URL) !== false
            && is_string($scheme)
            && in_array(strtolower($scheme), ['http', 'https'], true)
            && is_string($host)
            && $host !== '';

        if (!$isValid) {
            throw InvalidAplicacionException::becauseWebFormatIsInvalid($value);
        }

        return new self($value);
    }

    public function value(): string
    {
        return $this->value;
    }
}
