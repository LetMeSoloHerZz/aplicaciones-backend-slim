<?php

declare(strict_types=1);

namespace App\Application\Ports\In;

use App\Application\Dto\Command\UpdateUserCommand;
use App\Application\Dto\Response\UserResponse;

interface UpdateUserUseCase
{
    public function execute(UpdateUserCommand $command): UserResponse;
}
