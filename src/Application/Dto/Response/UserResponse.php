<?php

declare(strict_types=1);

namespace App\Application\Dto\Response;

/** Salida de un usuario. Por diseno NO tiene campo de clave ni de hash. */
final readonly class UserResponse
{
    public function __construct(
        public string $id,
        public string $name,
        public string $email,
        public string $role,
        public string $status,
        public string $createdAt,
        public string $updatedAt,
    ) {
    }
}
