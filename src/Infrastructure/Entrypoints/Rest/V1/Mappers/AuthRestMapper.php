<?php

declare(strict_types=1);

namespace App\Infrastructure\Entrypoints\Rest\V1\Mappers;

use App\Application\Dto\Command\LoginCommand;
use App\Application\Dto\Response\LoginResponse;
use App\Infrastructure\Entrypoints\Rest\V1\Dto\Request\LoginRequest;

final class AuthRestMapper
{
    public function __construct(private readonly UserRestMapper $users)
    {
    }

    public function toCommand(LoginRequest $request): LoginCommand
    {
        return new LoginCommand($request->email, $request->password);
    }

    /** @return array<string, mixed> */
    public function toArray(LoginResponse $response): array
    {
        return [
            'accessToken' => $response->accessToken,
            'tokenType' => $response->tokenType,
            'expiresIn' => $response->expiresIn,
            'user' => $this->users->toArray($response->user),
        ];
    }
}
