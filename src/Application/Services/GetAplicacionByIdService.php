<?php

declare(strict_types=1);

namespace App\Application\Services;

use App\Application\Dto\Query\GetAplicacionByIdQuery;
use App\Application\Dto\Response\AplicacionResponse;
use App\Application\Mappers\AplicacionMapper;
use App\Application\Ports\In\GetAplicacionByIdUseCase;
use App\Domain\Exceptions\AplicacionNotFoundException;
use App\Domain\Ports\Out\GetAplicacionByIdPort;
use App\Domain\ValueObjects\AplicacionId;

final class GetAplicacionByIdService implements GetAplicacionByIdUseCase
{
    public function __construct(
        private readonly GetAplicacionByIdPort $getById,
        private readonly AplicacionMapper $mapper,
    ) {
    }

    public function execute(GetAplicacionByIdQuery $query): AplicacionResponse
    {
        $id = AplicacionId::fromString($query->id);
        $aplicacion = $this->getById->getById($id);

        if ($aplicacion === null) {
            throw AplicacionNotFoundException::becauseIdWasNotFound($id->value());
        }

        return $this->mapper->toResponse($aplicacion);
    }
}
