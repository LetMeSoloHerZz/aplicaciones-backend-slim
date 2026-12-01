<?php

declare(strict_types=1);

namespace App\Application\Ports\In;

use App\Application\Dto\Command\LoginCommand;
use App\Application\Dto\Response\LoginResponse;

interface LoginUseCase
{
    public function execute(LoginCommand $command): LoginResponse;
}
