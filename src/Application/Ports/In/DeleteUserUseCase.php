<?php

declare(strict_types=1);

namespace App\Application\Ports\In;

use App\Application\Dto\Command\DeleteUserCommand;

interface DeleteUserUseCase
{
    public function execute(DeleteUserCommand $command): void;
}
