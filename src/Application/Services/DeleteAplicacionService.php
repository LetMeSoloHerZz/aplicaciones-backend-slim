<?php

declare(strict_types=1);

namespace App\Application\Services;

use App\Application\Dto\Command\DeleteAplicacionCommand;
use App\Application\Ports\In\DeleteAplicacionUseCase;
use App\Domain\Exceptions\AplicacionNotFoundException;
use App\Domain\Ports\Out\DeleteAplicacionPort;
use App\Domain\Ports\Out\GetAplicacionByIdPort;
use App\Domain\ValueObjects\AplicacionId;

final class DeleteAplicacionService implements DeleteAplicacionUseCase
{
    public function __construct(
        private readonly GetAplicacionByIdPort $getById,
        private readonly DeleteAplicacionPort $deleteAplicacion,
    ) {
    }

    public function execute(DeleteAplicacionCommand $command): void
    {
        $id = AplicacionId::fromString($command->id);

        if ($this->getById->getById($id) === null) {
            throw AplicacionNotFoundException::becauseIdWasNotFound($id->value());
        }

        $this->deleteAplicacion->deleteById($id);
    }
}
