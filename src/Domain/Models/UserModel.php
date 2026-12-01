<?php

declare(strict_types=1);

namespace App\Domain\Models;

use App\Domain\Enums\UserRole;
use App\Domain\Enums\UserStatus;
use App\Domain\ValueObjects\PasswordHash;
use App\Domain\ValueObjects\UserEmail;
use App\Domain\ValueObjects\UserId;
use App\Domain\ValueObjects\UserName;
use DateTimeImmutable;
use DateTimeZone;

final readonly class UserModel
{
    public function __construct(
        public UserId $id,
        public UserName $name,
        public UserEmail $email,
        public PasswordHash $passwordHash,
        public UserRole $role,
        public UserStatus $status,
        public DateTimeImmutable $createdAt,
        public DateTimeImmutable $updatedAt,
    ) {
    }

    public static function create(
        UserId $id,
        UserName $name,
        UserEmail $email,
        PasswordHash $passwordHash,
        UserRole $role,
        UserStatus $status = UserStatus::ACTIVE,
        ?DateTimeImmutable $now = null,
    ): self {
        $now ??= new DateTimeImmutable('now', new DateTimeZone('UTC'));

        return new self($id, $name, $email, $passwordHash, $role, $status, $now, $now);
    }

    /**
     * Devuelve una copia actualizada (inmutabilidad). Si $passwordHash es null
     * se conserva la clave actual.
     */
    public function update(
        UserName $name,
        UserEmail $email,
        ?PasswordHash $passwordHash,
        UserRole $role,
        UserStatus $status,
        ?DateTimeImmutable $now = null,
    ): self {
        $now ??= new DateTimeImmutable('now', new DateTimeZone('UTC'));

        return new self(
            $this->id,
            $name,
            $email,
            $passwordHash ?? $this->passwordHash,
            $role,
            $status,
            $this->createdAt,
            $now,
        );
    }

    public function isActive(): bool
    {
        return $this->status === UserStatus::ACTIVE;
    }
}
