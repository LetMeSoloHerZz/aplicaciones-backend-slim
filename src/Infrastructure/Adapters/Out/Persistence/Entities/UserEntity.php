<?php

declare(strict_types=1);

namespace App\Infrastructure\Adapters\Out\Persistence\Entities;

/** Fila de la tabla users tal como se guarda (tipos primitivos). */
final readonly class UserEntity
{
    public function __construct(
        public string $id,
        public string $name,
        public string $email,
        public string $passwordHash,
        public string $role,
        public string $status,
        public string $createdAt,
        public string $updatedAt,
    ) {
    }

    /** @param array<string, mixed> $row */
    public static function fromRow(array $row): self
    {
        return new self(
            (string) $row['id'],
            (string) $row['name'],
            (string) $row['email'],
            (string) $row['password_hash'],
            (string) $row['role'],
            (string) $row['status'],
            (string) $row['created_at'],
            (string) $row['updated_at'],
        );
    }

    /** @return array<string, string> */
    public function toParams(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'password_hash' => $this->passwordHash,
            'role' => $this->role,
            'status' => $this->status,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
        ];
    }
}
