<?php

declare(strict_types=1);

namespace App\Application\Ports\In;

use App\Application\Dto\Query\GetUserByIdQuery;
use App\Application\Dto\Response\UserResponse;

interface GetUserByIdUseCase
{
    public function execute(GetUserByIdQuery $query): UserResponse;
}
