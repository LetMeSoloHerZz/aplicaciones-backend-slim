<?php

declare(strict_types=1);

namespace Tests\Application\Fakes;

use App\Domain\Models\UserModel;
use App\Domain\Ports\Out\TokenIssuerPort;
use App\Domain\ValueObjects\AccessToken;

final class FakeTokenIssuer implements TokenIssuerPort
{
    public function issueFor(UserModel $user): AccessToken
    {
        return new AccessToken('token-for-' . $user->id->value(), 900);
    }
}
