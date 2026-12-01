<?php

declare(strict_types=1);

namespace App\Application\Dto\Response;

final readonly class LoginResponse
{
    public function __construct(
        public string $accessToken,
        public string $tokenType,
        public int $expiresIn,
        public UserResponse $user,
    ) {
    }
}
