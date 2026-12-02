<?php

declare(strict_types=1);

namespace Tests\Infrastructure;

use App\Domain\Enums\UserRole;
use App\Domain\Exceptions\UnauthorizedException;
use App\Domain\Models\UserModel;
use App\Domain\ValueObjects\PasswordHash;
use App\Domain\ValueObjects\UserEmail;
use App\Domain\ValueObjects\UserId;
use App\Domain\ValueObjects\UserName;
use App\Infrastructure\Adapters\Out\Security\JwtSettings;
use App\Infrastructure\Adapters\Out\Security\JwtTokenService;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class JwtTokenServiceTest extends TestCase
{
    private const SECRET = 'secreto-de-pruebas-con-mas-de-32-caracteres-123';

    private function settings(int $ttl = 900, string $issuer = 'pruebas'): JwtSettings
    {
        return new JwtSettings(self::SECRET, $ttl, $issuer);
    }

    private function user(UserRole $role = UserRole::ADMIN): UserModel
    {
        return UserModel::create(
            UserId::generate(),
            UserName::fromString('Ana Perez'),
            UserEmail::fromString('ana@example.com'),
            PasswordHash::fromString('hash'),
            $role,
        );
    }

    public function testIssuedTokenIsVerifiedAndCarriesIdentityAndRole(): void
    {
        $service = new JwtTokenService($this->settings());
        $user = $this->user();

        $token = $service->issueFor($user);
        $principal = $service->verify($token->value);

        $this->assertSame(900, $token->expiresInSeconds);
        $this->assertTrue($principal->userId->equals($user->id));
        $this->assertSame('ana@example.com', $principal->email->value());
        $this->assertSame(UserRole::ADMIN, $principal->role);
    }

    public function testTokenNeverContainsPasswordHash(): void
    {
        $service = new JwtTokenService($this->settings());

        $token = $service->issueFor($this->user());
        $payload = base64_decode(strtr(explode('.', $token->value)[1], '-_', '+/'));

        $this->assertStringNotContainsString('hash', $payload);
        $this->assertStringNotContainsString('password', $payload);
    }

    public function testTamperedTokenIsRejected(): void
    {
        $service = new JwtTokenService($this->settings());
        $token = $service->issueFor($this->user(UserRole::USER))->value;

        [$h, $p, $s] = explode('.', $token);
        $claims = json_decode(base64_decode(strtr($p, '-_', '+/')), true);
        $claims['role'] = 'ADMIN';
        $forged = rtrim(strtr(base64_encode(json_encode($claims)), '+/', '-_'), '=');

        $this->expectException(UnauthorizedException::class);

        $service->verify("$h.$forged.$s");
    }

    public function testTokenSignedWithAnotherSecretIsRejected(): void
    {
        $other = new JwtTokenService(new JwtSettings(str_repeat('x', 40), 900, 'pruebas'));
        $token = $other->issueFor($this->user())->value;

        $this->expectException(UnauthorizedException::class);

        (new JwtTokenService($this->settings()))->verify($token);
    }

    public function testExpiredTokenIsRejected(): void
    {
        $past = new JwtTokenService($this->settings(60), static fn (): int => time() - 3600);
        $token = $past->issueFor($this->user())->value;

        $this->expectException(UnauthorizedException::class);

        (new JwtTokenService($this->settings(60)))->verify($token);
    }

    public function testTokenFromAnotherIssuerIsRejected(): void
    {
        $token = (new JwtTokenService($this->settings(900, 'otro-emisor')))->issueFor($this->user())->value;

        $this->expectException(UnauthorizedException::class);

        (new JwtTokenService($this->settings(900, 'pruebas')))->verify($token);
    }

    public function testGarbageAndEmptyTokensAreRejected(): void
    {
        $service = new JwtTokenService($this->settings());

        foreach (['', '   ', 'abc', 'a.b.c', 'no-es-un-jwt'] as $garbage) {
            try {
                $service->verify($garbage);
                $this->fail("Deberia rechazar: '$garbage'");
            } catch (UnauthorizedException) {
                $this->assertTrue(true);
            }
        }
    }

    public function testSettingsRequireLongSecretAndPositiveTtl(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new JwtSettings('corto', 900, 'pruebas');
    }

    public function testSettingsRejectNonPositiveTtl(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new JwtSettings(self::SECRET, 0, 'pruebas');
    }
}
