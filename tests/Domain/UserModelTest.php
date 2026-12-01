<?php

declare(strict_types=1);

namespace Tests\Domain;

use App\Domain\Enums\UserRole;
use App\Domain\Enums\UserStatus;
use App\Domain\Models\UserModel;
use App\Domain\ValueObjects\PasswordHash;
use App\Domain\ValueObjects\UserEmail;
use App\Domain\ValueObjects\UserId;
use App\Domain\ValueObjects\UserName;
use PHPUnit\Framework\TestCase;

final class UserModelTest extends TestCase
{
    private function newUser(): UserModel
    {
        return UserModel::create(
            UserId::generate(),
            UserName::fromString('Ana Perez'),
            UserEmail::fromString('ana@example.com'),
            PasswordHash::fromString('hash-1'),
            UserRole::USER,
        );
    }

    public function testNewUserIsActiveByDefault(): void
    {
        $user = $this->newUser();

        $this->assertTrue($user->isActive());
        $this->assertSame(UserRole::USER, $user->role);
        $this->assertEquals($user->createdAt, $user->updatedAt);
    }

    public function testUpdateKeepsIdAndPasswordWhenNoNewHash(): void
    {
        $user = $this->newUser();

        $updated = $user->update(
            UserName::fromString('Ana Maria'),
            UserEmail::fromString('ana.maria@example.com'),
            null,
            UserRole::ADMIN,
            UserStatus::INACTIVE,
        );

        $this->assertTrue($user->id->equals($updated->id));
        $this->assertSame('hash-1', $updated->passwordHash->value());
        $this->assertSame('Ana Maria', $updated->name->value());
        $this->assertSame(UserRole::ADMIN, $updated->role);
        $this->assertFalse($updated->isActive());
        $this->assertEquals($user->createdAt, $updated->createdAt);
    }

    public function testUpdateReplacesPasswordHashWhenProvided(): void
    {
        $user = $this->newUser();

        $updated = $user->update(
            $user->name,
            $user->email,
            PasswordHash::fromString('hash-2'),
            $user->role,
            $user->status,
        );

        $this->assertSame('hash-2', $updated->passwordHash->value());
        $this->assertSame('hash-1', $user->passwordHash->value());
    }
}
