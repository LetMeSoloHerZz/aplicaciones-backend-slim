<?php

declare(strict_types=1);

namespace App\Infrastructure\Entrypoints\Rest\V1\Dto\Request;

final readonly class CreateUserRequest
{
    public function __construct(
        public string $name,
        public string $email,
        public string $password,
        public string $role,
        public string $status,
    ) {
    }

    public static function fromBody(mixed $body): self
    {
        $reader = BodyReader::from($body);

        $request = new self(
            $reader->string('name'),
            $reader->string('email'),
            $reader->string('password'),
            $reader->stringOr('role', 'USER'),
            $reader->stringOr('status', 'ACTIVE'),
        );
        $reader->assertValid();

        return $request;
    }
}
