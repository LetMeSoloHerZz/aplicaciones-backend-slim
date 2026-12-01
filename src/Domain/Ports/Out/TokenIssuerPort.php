<?php

declare(strict_types=1);

namespace App\Domain\Ports\Out;

use App\Domain\Models\UserModel;
use App\Domain\ValueObjects\AccessToken;

interface TokenIssuerPort
{
    public function issueFor(UserModel $user): AccessToken;
}
