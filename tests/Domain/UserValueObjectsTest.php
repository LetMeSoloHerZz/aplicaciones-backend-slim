<?php

declare(strict_types=1);

namespace Tests\Domain;

use App\Domain\Enums\UserRole;
use App\Domain\Enums\UserStatus;
use App\Domain\Exceptions\InvalidUserException;
use App\Domain\ValueObjects\PasswordHash;
use App\Domain\ValueObjects\PlainPassword;
use App\Domain\ValueObjects\UserEmail;
use App\Domain\ValueObjects\UserId;
use App\Domain\ValueObjects\UserName;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class UserValueObjectsTest extends TestCase
{
    public function testUserIdGeneratesValidUuid(): void
    {
        $id = UserId::generate();

        $this->assertSame($id->value(), UserId::fromString($id->value())->value());
    }

    public function testUserIdRejectsInvalidFormat(): void
    {
        $this->expectException(InvalidUserException::class);

        UserId::fromString('not-a-uuid');
    }

    public function testUserNameIsTrimmed(): void
    {
        $this->assertSame('Ana Perez', UserName::fromString('  Ana Perez ')->value());
    }

    #[DataProvider('invalidNames')]
    public function testUserNameRejectsInvalid(string $name): void
    {
        $this->expectException(InvalidUserException::class);

        UserName::fromString($name);
    }

    /** @return array<string, array{string}> */
    public static function invalidNames(): array
    {
        return [
            'empty' => [''],
            'blank' => ['   '],
            'too short' => ['A'],
            'too long' => [str_repeat('x', 101)],
        ];
    }

    public function testEmailIsLowercased(): void
    {
        $this->assertSame('ana@example.com', UserEmail::fromString(' Ana@Example.COM ')->value());
    }

    #[DataProvider('invalidEmails')]
    public function testEmailRejectsInvalid(string $email): void
    {
        $this->expectException(InvalidUserException::class);

        UserEmail::fromString($email);
    }

    /** @return array<string, array{string}> */
    public static function invalidEmails(): array
    {
        return [
            'empty' => [''],
            'no at' => ['ana.example.com'],
            'no domain' => ['ana@'],
            'spaces' => ['ana perez@example.com'],
        ];
    }

    public function testPasswordAcceptsStrongValue(): void
    {
        $this->assertSame('Segura123', PlainPassword::fromString('Segura123')->value());
    }

    #[DataProvider('weakPasswords')]
    public function testPasswordRejectsWeakValues(string $password): void
    {
        $this->expectException(InvalidUserException::class);

        PlainPassword::fromString($password);
    }

    /** @return array<string, array{string}> */
    public static function weakPasswords(): array
    {
        return [
            'too short' => ['Ab1'],
            'no uppercase' => ['segura123'],
            'no lowercase' => ['SEGURA123'],
            'no digit' => ['SeguraSegura'],
            'too long' => [str_repeat('Aa1', 30)],
        ];
    }

    public function testPasswordIsHiddenInDebugOutput(): void
    {
        $dump = print_r(PlainPassword::fromString('Segura123'), true);

        $this->assertStringNotContainsString('Segura123', $dump);
    }

    public function testPasswordHashRejectsEmpty(): void
    {
        $this->expectException(InvalidUserException::class);

        PasswordHash::fromString('  ');
    }

    public function testRoleAndStatusAreParsedIgnoringCase(): void
    {
        $this->assertSame(UserRole::ADMIN, UserRole::fromInput(' admin '));
        $this->assertSame(UserStatus::INACTIVE, UserStatus::fromInput('inactive'));
        $this->assertTrue(UserRole::ADMIN->isAdmin());
        $this->assertFalse(UserRole::USER->isAdmin());
    }

    public function testRoleRejectsUnknownValue(): void
    {
        $this->expectException(InvalidUserException::class);

        UserRole::fromInput('SUPERUSER');
    }

    public function testStatusRejectsUnknownValue(): void
    {
        $this->expectException(InvalidUserException::class);

        UserStatus::fromInput('BLOCKED');
    }
}
