<?php

declare(strict_types=1);

namespace Tests\Infrastructure;

use App\Domain\ValueObjects\PlainPassword;
use App\Infrastructure\Adapters\Out\Security\BcryptPasswordHasher;
use PHPUnit\Framework\TestCase;

final class BcryptPasswordHasherTest extends TestCase
{
    public function testHashIsBcryptAndNotThePlainText(): void
    {
        $hasher = new BcryptPasswordHasher(4);

        $hash = $hasher->hash(PlainPassword::fromString('Secreta123'));

        $this->assertStringContainsString('$2y$', $hash->value());
        $this->assertStringNotContainsString('Secreta123', $hash->value());
    }

    public function testVerifyAcceptsRightAndRejectsWrongPassword(): void
    {
        $hasher = new BcryptPasswordHasher(4);
        $hash = $hasher->hash(PlainPassword::fromString('Secreta123'));

        $this->assertTrue($hasher->verify(PlainPassword::forLogin('Secreta123'), $hash));
        $this->assertFalse($hasher->verify(PlainPassword::forLogin('secreta123'), $hash));
    }

    public function testSamePasswordGivesDifferentHashesBecauseOfSalt(): void
    {
        $hasher = new BcryptPasswordHasher(4);
        $plain = PlainPassword::fromString('Secreta123');

        $this->assertNotSame($hasher->hash($plain)->value(), $hasher->hash($plain)->value());
    }
}
