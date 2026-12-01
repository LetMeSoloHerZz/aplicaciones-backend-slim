<?php

declare(strict_types=1);

namespace App\Application\Ports\In;

use App\Application\Dto\Command\DeleteAplicacionCommand;

interface DeleteAplicacionUseCase
{
    public function execute(DeleteAplicacionCommand $command): void;
}
