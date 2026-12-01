<?php

declare(strict_types=1);

namespace App\Domain\Ports\Out;

use App\Domain\Models\UserModel;
use App\Domain\ValueObjects\UserEmail;

interface GetUserByEmailPort
{
    public function getByEmail(UserEmail $email): ?UserModel;
}
