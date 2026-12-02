<?php

declare(strict_types=1);

namespace App\Infrastructure\Entrypoints\Rest\V1\Dto\Request;

final readonly class LoginRequest
{
    public function __construct(
        public string $email,
        public string $password,
    ) {
    }

    public static function fromBody(mixed $body): self
    {
        $reader = BodyReader::from($body);

        $request = new self($reader->string('email'), $reader->string('password'));
        $reader->assertValid();

        return $request;
    }
}
