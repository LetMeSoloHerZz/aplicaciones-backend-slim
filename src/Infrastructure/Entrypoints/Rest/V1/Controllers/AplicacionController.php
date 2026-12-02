<?php

declare(strict_types=1);

namespace App\Infrastructure\Entrypoints\Rest\V1\Controllers;

use App\Application\Dto\Command\DeleteAplicacionCommand;
use App\Application\Dto\Query\GetAplicacionByIdQuery;
use App\Application\Ports\In\CreateAplicacionUseCase;
use App\Application\Ports\In\DeleteAplicacionUseCase;
use App\Application\Ports\In\GetAllAplicacionesUseCase;
use App\Application\Ports\In\GetAplicacionByIdUseCase;
use App\Application\Ports\In\UpdateAplicacionUseCase;
use App\Infrastructure\Entrypoints\Rest\V1\Dto\Request\AplicacionRequest;
use App\Infrastructure\Entrypoints\Rest\V1\Http\JsonResponder;
use App\Infrastructure\Entrypoints\Rest\V1\Mappers\AplicacionRestMapper;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

/** CRUD de aplicaciones. Lectura: cualquier usuario autenticado. Escritura: ADMIN (ver Routes). */
final class AplicacionController
{
    public function __construct(
        private readonly CreateAplicacionUseCase $createAplicacion,
        private readonly UpdateAplicacionUseCase $updateAplicacion,
        private readonly DeleteAplicacionUseCase $deleteAplicacion,
        private readonly GetAplicacionByIdUseCase $getAplicacionById,
        private readonly GetAllAplicacionesUseCase $getAllAplicaciones,
        private readonly AplicacionRestMapper $mapper,
        private readonly JsonResponder $responder,
    ) {
    }

    public function list(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        return $this->responder->json($response, 200, $this->mapper->toArrayList($this->getAllAplicaciones->execute()));
    }

    /** @param array<string, string> $args */
    public function get(ServerRequestInterface $request, ResponseInterface $response, array $args): ResponseInterface
    {
        $app = $this->getAplicacionById->execute(new GetAplicacionByIdQuery($args['id']));

        return $this->responder->json($response, 200, $this->mapper->toArray($app));
    }

    public function create(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $dto = AplicacionRequest::fromBody($request->getParsedBody());

        $created = $this->createAplicacion->execute($this->mapper->toCreateCommand($dto));

        return $this->responder
            ->json($response, 201, $this->mapper->toArray($created))
            ->withHeader('Location', '/api/v1/aplicaciones/' . $created->id);
    }

    /** @param array<string, string> $args */
    public function update(ServerRequestInterface $request, ResponseInterface $response, array $args): ResponseInterface
    {
        $dto = AplicacionRequest::fromBody($request->getParsedBody());

        $updated = $this->updateAplicacion->execute($this->mapper->toUpdateCommand($args['id'], $dto));

        return $this->responder->json($response, 200, $this->mapper->toArray($updated));
    }

    /** @param array<string, string> $args */
    public function delete(ServerRequestInterface $request, ResponseInterface $response, array $args): ResponseInterface
    {
        $this->deleteAplicacion->execute(new DeleteAplicacionCommand($args['id']));

        return $this->responder->noContent($response);
    }
}
