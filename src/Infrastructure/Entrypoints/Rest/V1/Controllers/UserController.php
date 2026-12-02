<?php

declare(strict_types=1);

namespace App\Infrastructure\Entrypoints\Rest\V1\Controllers;

use App\Application\Dto\Command\DeleteUserCommand;
use App\Application\Dto\Query\GetUserByIdQuery;
use App\Application\Ports\In\CreateUserUseCase;
use App\Application\Ports\In\DeleteUserUseCase;
use App\Application\Ports\In\GetAllUsersUseCase;
use App\Application\Ports\In\GetUserByIdUseCase;
use App\Application\Ports\In\UpdateUserUseCase;
use App\Infrastructure\Entrypoints\Rest\V1\Dto\Request\CreateUserRequest;
use App\Infrastructure\Entrypoints\Rest\V1\Dto\Request\UpdateUserRequest;
use App\Infrastructure\Entrypoints\Rest\V1\Http\JsonResponder;
use App\Infrastructure\Entrypoints\Rest\V1\Mappers\UserRestMapper;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

/** Gestion de usuarios. Las rutas estan protegidas con JWT y rol ADMIN en Routes. */
final class UserController
{
    public function __construct(
        private readonly CreateUserUseCase $createUser,
        private readonly UpdateUserUseCase $updateUser,
        private readonly DeleteUserUseCase $deleteUser,
        private readonly GetUserByIdUseCase $getUserById,
        private readonly GetAllUsersUseCase $getAllUsers,
        private readonly UserRestMapper $mapper,
        private readonly JsonResponder $responder,
    ) {
    }

    public function list(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        return $this->responder->json($response, 200, $this->mapper->toArrayList($this->getAllUsers->execute()));
    }

    /** @param array<string, string> $args */
    public function get(ServerRequestInterface $request, ResponseInterface $response, array $args): ResponseInterface
    {
        $user = $this->getUserById->execute(new GetUserByIdQuery($args['id']));

        return $this->responder->json($response, 200, $this->mapper->toArray($user));
    }

    public function create(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $dto = CreateUserRequest::fromBody($request->getParsedBody());

        $created = $this->createUser->execute($this->mapper->toCreateCommand($dto));

        return $this->responder
            ->json($response, 201, $this->mapper->toArray($created))
            ->withHeader('Location', '/api/v1/users/' . $created->id);
    }

    /** @param array<string, string> $args */
    public function update(ServerRequestInterface $request, ResponseInterface $response, array $args): ResponseInterface
    {
        $dto = UpdateUserRequest::fromBody($request->getParsedBody());

        $updated = $this->updateUser->execute($this->mapper->toUpdateCommand($args['id'], $dto));

        return $this->responder->json($response, 200, $this->mapper->toArray($updated));
    }

    /** @param array<string, string> $args */
    public function delete(ServerRequestInterface $request, ResponseInterface $response, array $args): ResponseInterface
    {
        $this->deleteUser->execute(new DeleteUserCommand($args['id']));

        return $this->responder->noContent($response);
    }
}
