<?php

declare(strict_types=1);

namespace App\Application\Services;

use App\Application\Mappers\AplicacionMapper;
use App\Application\Ports\In\GetAllAplicacionesUseCase;
use App\Domain\Ports\Out\GetAllAplicacionesPort;

final class GetAllAplicacionesService implements GetAllAplicacionesUseCase
{
    public function __construct(
        private readonly GetAllAplicacionesPort $getAll,
        private readonly AplicacionMapper $mapper,
    ) {
    }

    public function execute(): array
    {
        return $this->mapper->toResponseList($this->getAll->getAll());
    }
}
