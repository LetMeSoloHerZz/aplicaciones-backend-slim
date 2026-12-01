<?php

declare(strict_types=1);

namespace App\Application\Services;

use App\Application\Dto\Command\CreateAplicacionCommand;
use App\Application\Dto\Response\AplicacionResponse;
use App\Application\Mappers\AplicacionMapper;
use App\Application\Ports\In\CreateAplicacionUseCase;
use App\Domain\Exceptions\AplicacionAlreadyExistsException;
use App\Domain\Ports\Out\GetAplicacionByNombrePort;
use App\Domain\Ports\Out\SaveAplicacionPort;
use App\Domain\ValueObjects\AplicacionId;

final class CreateAplicacionService implements CreateAplicacionUseCase
{
    public function __construct(
        private readonly GetAplicacionByNombrePort $getByNombre,
        private readonly SaveAplicacionPort $saveAplicacion,
        private readonly AplicacionMapper $mapper,
    ) {
    }

    public function execute(CreateAplicacionCommand $command): AplicacionResponse
    {
        // El mapper arma el modelo y el modelo valida las reglas del ejercicio 21.
        $aplicacion = $this->mapper->toModel(AplicacionId::generate(), $command);

        if ($this->getByNombre->getByNombre($aplicacion->nombre) !== null) {
            throw AplicacionAlreadyExistsException::becauseNombreAlreadyExists($aplicacion->nombre->value());
        }

        return $this->mapper->toResponse($this->saveAplicacion->save($aplicacion));
    }
}
