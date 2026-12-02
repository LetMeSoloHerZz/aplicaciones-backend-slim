<?php

declare(strict_types=1);

namespace App\Infrastructure\Adapters\Out\Security;

use App\Domain\Enums\UserRole;
use App\Domain\Exceptions\UnauthorizedException;
use App\Domain\Models\AuthenticatedPrincipal;
use App\Domain\Models\UserModel;
use App\Domain\Ports\Out\TokenIssuerPort;
use App\Domain\Ports\Out\TokenVerifierPort;
use App\Domain\ValueObjects\AccessToken;
use App\Domain\ValueObjects\UserEmail;
use App\Domain\ValueObjects\UserId;
use Closure;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Throwable;

/**
 * Emite y valida JWT firmados con HS256. Aqui se comprueban firma, expiracion
 * (exp), vigencia (nbf) y emisor (iss); el token jamas lleva la clave del usuario.
 */
final class JwtTokenService implements TokenIssuerPort, TokenVerifierPort
{
    private const ALGORITHM = 'HS256';

    /** @var Closure(): int */
    private Closure $clock;

    /** @param (Closure(): int)|null $clock Solo para pruebas: devuelve el "ahora" en segundos. */
    public function __construct(
        private readonly JwtSettings $settings,
        ?Closure $clock = null,
    ) {
        $this->clock = $clock ?? static fn (): int => time();
    }

    public function issueFor(UserModel $user): AccessToken
    {
        $now = ($this->clock)();

        $payload = [
            'iss' => $this->settings->issuer,
            'iat' => $now,
            'nbf' => $now,
            'exp' => $now + $this->settings->ttlSeconds,
            'sub' => $user->id->value(),
            'email' => $user->email->value(),
            'role' => $user->role->value,
        ];

        return new AccessToken(
            JWT::encode($payload, $this->settings->secret, self::ALGORITHM),
            $this->settings->ttlSeconds,
        );
    }

    public function verify(string $token): AuthenticatedPrincipal
    {
        $token = trim($token);

        if ($token === '') {
            throw UnauthorizedException::becauseTokenIsMissing();
        }

        try {
            // decode valida la firma HS256 y los claims exp y nbf.
            $claims = JWT::decode($token, new Key($this->settings->secret, self::ALGORITHM));

            if (($claims->iss ?? null) !== $this->settings->issuer) {
                throw UnauthorizedException::becauseTokenIsInvalid();
            }

            return new AuthenticatedPrincipal(
                UserId::fromString((string) ($claims->sub ?? '')),
                UserEmail::fromString((string) ($claims->email ?? '')),
                UserRole::fromInput((string) ($claims->role ?? '')),
            );
        } catch (UnauthorizedException $e) {
            throw $e;
        } catch (Throwable) {
            // Firma incorrecta, token vencido, mal formado o con claims invalidos.
            throw UnauthorizedException::becauseTokenIsInvalid();
        }
    }
}
