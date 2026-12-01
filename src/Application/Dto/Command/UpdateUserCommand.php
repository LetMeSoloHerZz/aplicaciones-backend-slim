<?php

declare(strict_types=1);

namespace App\Application\Dto\Command;

final readonly class UpdateUserCommand
{
    /** $password null = conservar la clave actual. */
    public function __construct(
        public string $id,
        public string $name,
        public string $email,
        public ?string $password,
        public string $role,
        public string $status,
    ) {
    }

    public function __debugInfo(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'password' => $this->password === null ? null : '***',
            'role' => $this->role,
            'status' => $this->status,
        ];
    }
}
