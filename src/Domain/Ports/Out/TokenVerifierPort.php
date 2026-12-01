<?php

declare(strict_types=1);

namespace App\Domain\Ports\Out;

use App\Domain\Models\AuthenticatedPrincipal;

interface TokenVerifierPort
{
    /** @throws \App\Domain\Exceptions\UnauthorizedException si el token es invalido o expiro */
    public function verify(string $token): AuthenticatedPrincipal;
}
