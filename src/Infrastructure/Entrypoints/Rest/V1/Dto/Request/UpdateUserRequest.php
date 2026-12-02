<?php

declare(strict_types=1);

namespace App\Infrastructure\Entrypoints\Rest\V1\Dto\Request;

final readonly class UpdateUserRequest
{
    /** $password null = no cambiar la clave. */
    public function __construct(
        public string $name,
        public string $email,
        public ?string $password,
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
            $reader->optionalString('password'),
            $reader->string('role'),
            $reader->string('status'),
        );
        $reader->assertValid();

        return $request;
    }
}
