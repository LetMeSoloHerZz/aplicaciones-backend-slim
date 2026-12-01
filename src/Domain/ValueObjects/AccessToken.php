<?php

declare(strict_types=1);

namespace App\Domain\ValueObjects;

/** Resultado de emitir un JWT: el token firmado y su vigencia en segundos. */
final readonly class AccessToken
{
    public function __construct(
        public string $value,
        public int $expiresInSeconds,
    ) {
    }
}
