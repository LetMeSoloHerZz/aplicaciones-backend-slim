<?php

declare(strict_types=1);

namespace App\Domain\Ports\Out;

use App\Domain\ValueObjects\UserId;

interface DeleteUserPort
{
    public function deleteById(UserId $id): void;
}
