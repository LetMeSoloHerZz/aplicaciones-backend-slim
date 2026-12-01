<?php

declare(strict_types=1);

namespace App\Application\Dto\Command;

final readonly class CreateUserCommand
{
    public function __construct(
        public string $name,
        public string $email,
        public string $password,
        public string $role = 'USER',
        public string $status = 'ACTIVE',
    ) {
    }

    public function __debugInfo(): array
    {
        return [
            'name' => $this->name,
            'email' => $this->email,
            'password' => '***',
            'role' => $this->role,
            'status' => $this->status,
        ];
    }
}
