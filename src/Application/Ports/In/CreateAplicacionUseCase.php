<?php

declare(strict_types=1);

namespace App\Application\Ports\In;

use App\Application\Dto\Command\CreateAplicacionCommand;
use App\Application\Dto\Response\AplicacionResponse;

interface CreateAplicacionUseCase
{
    public function execute(CreateAplicacionCommand $command): AplicacionResponse;
}
