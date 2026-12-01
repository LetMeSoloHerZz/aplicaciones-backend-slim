<?php

declare(strict_types=1);

namespace App\Domain\Ports\Out;

use App\Domain\Models\UserModel;

interface SaveUserPort
{
    public function save(UserModel $user): UserModel;
}
