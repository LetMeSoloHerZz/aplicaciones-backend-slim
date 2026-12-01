<?php

declare(strict_types=1);

namespace App\Application\Ports\In;

use App\Application\Dto\Response\AplicacionResponse;

interface GetAllAplicacionesUseCase
{
    /** @return list<AplicacionResponse> */
    public function execute(): array;
}
