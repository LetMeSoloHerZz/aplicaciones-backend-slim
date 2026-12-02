<?php

declare(strict_types=1);

namespace App\Infrastructure\Entrypoints\Rest\V1\Middleware;

use App\Domain\Enums\UserRole;
use App\Domain\Exceptions\ForbiddenException;
use App\Domain\Exceptions\UnauthorizedException;
use App\Domain\Models\AuthenticatedPrincipal;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

/**
 * AUTORIZACION. Se coloca despues de JwtAuthMiddleware y solo deja pasar a los
 * roles indicados; para los demas responde 403.
 */
final class RequireRoleMiddleware implements MiddlewareInterface
{
    /** @var list<UserRole> */
    private array $allowedRoles;

    public function __construct(UserRole ...$allowedRoles)
    {
        $this->allowedRoles = array_values($allowedRoles);
    }

    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $principal = $request->getAttribute(JwtAuthMiddleware::PRINCIPAL_ATTRIBUTE);

        if (!$principal instanceof AuthenticatedPrincipal) {
            throw UnauthorizedException::becauseTokenIsMissing();
        }

        if (!in_array($principal->role, $this->allowedRoles, true)) {
            throw ForbiddenException::becauseRoleIsNotAllowed($principal->role->value);
        }

        return $handler->handle($request);
    }
}
