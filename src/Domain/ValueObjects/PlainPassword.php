<?php

declare(strict_types=1);

namespace App\Domain\ValueObjects;

use App\Domain\Constants\UserLimits;
use App\Domain\Exceptions\InvalidUserException;

/**
 * Clave en texto plano: solo vive en memoria durante la creacion o el login.
 * Nunca se guarda ni se devuelve; la persistencia recibe unicamente su hash.
 */
final readonly class PlainPassword
{
    private function __construct(private string $value)
    {
    }

    public static function fromString(string $value): self
    {
        $length = strlen($value);

        $isStrong = $length >= UserLimits::PASSWORD_MIN_LENGTH
            && $length <= UserLimits::PASSWORD_MAX_LENGTH
            && preg_match('/[a-z]/', $value) === 1
            && preg_match('/[A-Z]/', $value) === 1
            && preg_match('/\d/', $value) === 1;

        if (!$isStrong) {
            throw InvalidUserException::becausePasswordIsWeak();
        }

        return new self($value);
    }

    /** Para el login: no se aplican las reglas de fortaleza a una clave ya guardada. */
    public static function forLogin(string $value): self
    {
        return new self($value);
    }

    public function value(): string
    {
        return $this->value;
    }

    public function __debugInfo(): array
    {
        return ['value' => '***'];
    }
}
