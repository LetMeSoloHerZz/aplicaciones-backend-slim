<?php

declare(strict_types=1);

namespace App\Application\Services;

use App\Application\Dto\Command\UpdateAplicacionCommand;
use App\Application\Dto\Response\AplicacionResponse;
use App\Application\Mappers\AplicacionMapper;
use App\Application\Ports\In\UpdateAplicacionUseCase;
use App\Domain\Exceptions\AplicacionAlreadyExistsException;
use App\Domain\Exceptions\AplicacionNotFoundException;
use App\Domain\Ports\Out\GetAplicacionByIdPort;
use App\Domain\Ports\Out\GetAplicacionByNombrePort;
use App\Domain\Ports\Out\UpdateAplicacionPort;
use App\Domain\ValueObjects\AplicacionId;

final class UpdateAplicacionService implements UpdateAplicacionUseCase
{
    public function __construct(
        private readonly GetAplicacionByIdPort $getById,
        private readonly GetAplicacionByNombrePort $getByNombre,
        private readonly UpdateAplicacionPort $updateAplicacion,
        private readonly AplicacionMapper $mapper,
    ) {
    }

    public function execute(UpdateAplicacionCommand $command): AplicacionResponse
    {
        $id = AplicacionId::fromString($command->id);

        if ($this->getById->getById($id) === null) {
            throw AplicacionNotFoundException::becauseIdWasNotFound($id->value());
        }

        $updated = $this->mapper->toModel($id, $command);

        $sameNameOwner = $this->getByNombre->getByNombre($updated->nombre);
        if ($sameNameOwner !== null && !$sameNameOwner->id->equals($id)) {
            throw AplicacionAlreadyExistsException::becauseNombreAlreadyExists($updated->nombre->value());
        }

        return $this->mapper->toResponse($this->updateAplicacion->update($updated));
    }
}
