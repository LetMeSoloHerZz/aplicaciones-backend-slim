<?php

declare(strict_types=1);

namespace App\Application\Ports\In;

use App\Application\Dto\Query\GetAplicacionByIdQuery;
use App\Application\Dto\Response\AplicacionResponse;

interface GetAplicacionByIdUseCase
{
    public function execute(GetAplicacionByIdQuery $query): AplicacionResponse;
}
