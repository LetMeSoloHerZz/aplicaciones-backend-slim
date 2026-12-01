<?php

declare(strict_types=1);

namespace App\Application\Dto\Command;

final readonly class LoginCommand
{
    public function __construct(
        public string $email,
        public string $password,
    ) {
    }

    public function __debugInfo(): array
    {
        return ['email' => $this->email, 'password' => '***'];
    }
}
