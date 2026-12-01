<?php

declare(strict_types=1);

namespace App\Application\Ports\In;

use App\Application\Dto\Command\UpdateAplicacionCommand;
use App\Application\Dto\Response\AplicacionResponse;

interface UpdateAplicacionUseCase
{
    public function execute(UpdateAplicacionCommand $command): AplicacionResponse;
}
