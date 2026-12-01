<?php

declare(strict_types=1);

namespace App\Domain\Ports\Out;

use App\Domain\Models\UserModel;

interface GetAllUsersPort
{
    /** @return list<UserModel> */
    public function getAll(): array;
}
