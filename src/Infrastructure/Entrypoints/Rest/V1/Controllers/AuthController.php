<?php

declare(strict_types=1);

namespace App\Infrastructure\Entrypoints\Rest\V1\Controllers;

use App\Application\Dto\Query\GetUserByIdQuery;
use App\Application\Ports\In\GetUserByIdUseCase;
use App\Application\Ports\In\LoginUseCase;
use App\Domain\Exceptions\UnauthorizedException;
use App\Domain\Models\AuthenticatedPrincipal;
use App\Infrastructure\Entrypoints\Rest\V1\Dto\Request\LoginRequest;
use App\Infrastructure\Entrypoints\Rest\V1\Http\JsonResponder;
use App\Infrastructure\Entrypoints\Rest\V1\Mappers\AuthRestMapper;
use App\Infrastructure\Entrypoints\Rest\V1\Mappers\UserRestMapper;
use App\Infrastructure\Entrypoints\Rest\V1\Middleware\JwtAuthMiddleware;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

final class AuthController
{
    public function __construct(
        private readonly LoginUseCase $login,
        private readonly GetUserByIdUseCase $getUserById,
        private readonly AuthRestMapper $authMapper,
        private readonly UserRestMapper $userMapper,
        private readonly JsonResponder $responder,
    ) {
    }

    public function login(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $dto = LoginRequest::fromBody($request->getParsedBody());

        $result = $this->login->execute($this->authMapper->toCommand($dto));

        return $this->responder->json($response, 200, $this->authMapper->toArray($result));
    }

    /** Devuelve el usuario dueno del token (cualquier rol autenticado). */
    public function me(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $principal = $request->getAttribute(JwtAuthMiddleware::PRINCIPAL_ATTRIBUTE);

        if (!$principal instanceof AuthenticatedPrincipal) {
            throw UnauthorizedException::becauseTokenIsMissing();
        }

        $user = $this->getUserById->execute(new GetUserByIdQuery($principal->userId->value()));

        return $this->responder->json($response, 200, $this->userMapper->toArray($user));
    }
}
