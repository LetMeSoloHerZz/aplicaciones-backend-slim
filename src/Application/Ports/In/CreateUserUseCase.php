<?php

declare(strict_types=1);

namespace App\Application\Ports\In;

use App\Application\Dto\Command\CreateUserCommand;
use App\Application\Dto\Response\UserResponse;

interface CreateUserUseCase
{
    public function execute(CreateUserCommand $command): UserResponse;
}
