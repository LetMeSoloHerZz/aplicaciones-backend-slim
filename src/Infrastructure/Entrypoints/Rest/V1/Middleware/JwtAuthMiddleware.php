<?php

declare(strict_types=1);

namespace App\Infrastructure\Entrypoints\Rest\V1\Middleware;

use App\Domain\Exceptions\UnauthorizedException;
use App\Domain\Models\AuthenticatedPrincipal;
use App\Domain\Ports\Out\GetUserByIdPort;
use App\Domain\Ports\Out\TokenVerifierPort;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

/**
 * AUTENTICACION. Exige "Authorization: Bearer <jwt>", valida el token y deja la
 * identidad en el atributo "principal" de la peticion. Ademas comprueba que el
 * usuario siga existiendo y activo, y toma su rol ACTUAL de la base de datos
 * (un token no sobrevive al borrado o desactivacion de la cuenta).
 */
final class JwtAuthMiddleware implements MiddlewareInterface
{
    public const PRINCIPAL_ATTRIBUTE = 'principal';

    public function __construct(
        private readonly TokenVerifierPort $tokenVerifier,
        private readonly GetUserByIdPort $users,
    ) {
    }

    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $tokenPrincipal = $this->tokenVerifier->verify($this->extractBearerToken($request));

        $user = $this->users->getById($tokenPrincipal->userId);

        if ($user === null || !$user->isActive()) {
            throw UnauthorizedException::becauseTokenIsInvalid();
        }

        $principal = new AuthenticatedPrincipal($user->id, $user->email, $user->role);

        return $handler->handle($request->withAttribute(self::PRINCIPAL_ATTRIBUTE, $principal));
    }

    private function extractBearerToken(ServerRequestInterface $request): string
    {
        $header = trim($request->getHeaderLine('Authorization'));

        if ($header === '') {
            throw UnauthorizedException::becauseTokenIsMissing();
        }

        if (preg_match('/^Bearer\s+(\S+)$/i', $header, $matches) !== 1) {
            throw UnauthorizedException::becauseTokenIsInvalid();
        }

        return $matches[1];
    }
}
