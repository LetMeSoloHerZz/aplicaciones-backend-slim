<?php

declare(strict_types=1);

namespace App\Infrastructure\Adapters\Out\Security;

use App\Common\Env;
use InvalidArgumentException;

final readonly class JwtSettings
{
    public const MIN_SECRET_BYTES = 32;

    public function __construct(
        public string $secret,
        public int $ttlSeconds,
        public string $issuer,
    ) {
        if (strlen($secret) < self::MIN_SECRET_BYTES) {
            throw new InvalidArgumentException(
                'JWT_SECRET debe tener al menos ' . self::MIN_SECRET_BYTES . ' caracteres.'
            );
        }

        if ($ttlSeconds < 1) {
            throw new InvalidArgumentException('JWT_EXPIRATION_SECONDS debe ser mayor que 0.');
        }
    }

    public static function fromEnv(): self
    {
        return new self(
            Env::get('JWT_SECRET', '') ?? '',
            (int) (Env::get('JWT_EXPIRATION_SECONDS', '900') ?? '900'),
            Env::get('JWT_ISSUER', 'aplicaciones-backend-slim') ?? 'aplicaciones-backend-slim',
        );
    }

    public function __debugInfo(): array
    {
        return ['secret' => '***', 'ttlSeconds' => $this->ttlSeconds, 'issuer' => $this->issuer];
    }
}
