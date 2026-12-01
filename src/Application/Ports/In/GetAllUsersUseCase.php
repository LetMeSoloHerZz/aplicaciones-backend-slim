<?php

declare(strict_types=1);

namespace App\Application\Ports\In;

use App\Application\Dto\Response\UserResponse;

interface GetAllUsersUseCase
{
    /** @return list<UserResponse> */
    public function execute(): array;
}
