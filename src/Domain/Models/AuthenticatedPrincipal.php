<?php

declare(strict_types=1);

namespace App\Domain\Models;

use App\Domain\Enums\UserRole;
use App\Domain\ValueObjects\UserEmail;
use App\Domain\ValueObjects\UserId;

/** Identidad extraida de un JWT valido: quien llama y con que rol. */
final readonly class AuthenticatedPrincipal
{
    public function __construct(
        public UserId $userId,
        public UserEmail $email,
        public UserRole $role,
    ) {
    }
}
