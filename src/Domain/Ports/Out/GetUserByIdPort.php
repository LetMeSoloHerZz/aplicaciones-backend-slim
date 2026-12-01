<?php

declare(strict_types=1);

namespace App\Domain\Ports\Out;

use App\Domain\Models\UserModel;
use App\Domain\ValueObjects\UserId;

interface GetUserByIdPort
{
    public function getById(UserId $id): ?UserModel;
}
