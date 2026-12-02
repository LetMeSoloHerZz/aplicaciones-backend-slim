<?php

declare(strict_types=1);

namespace App\Infrastructure\Entrypoints\Rest\V1\Mappers;

use App\Application\Dto\Command\CreateUserCommand;
use App\Application\Dto\Command\UpdateUserCommand;
use App\Application\Dto\Response\UserResponse;
use App\Infrastructure\Entrypoints\Rest\V1\Dto\Request\CreateUserRequest;
use App\Infrastructure\Entrypoints\Rest\V1\Dto\Request\UpdateUserRequest;

final class UserRestMapper
{
    public function toCreateCommand(CreateUserRequest $request): CreateUserCommand
    {
        return new CreateUserCommand(
            $request->name,
            $request->email,
            $request->password,
            $request->role,
            $request->status,
        );
    }

    public function toUpdateCommand(string $id, UpdateUserRequest $request): UpdateUserCommand
    {
        return new UpdateUserCommand(
            $id,
            $request->name,
            $request->email,
            $request->password,
            $request->role,
            $request->status,
        );
    }

    /**
     * Lista explicita de campos: nunca se serializa nada que no se haya escogido aqui.
     *
     * @return array<string, mixed>
     */
    public function toArray(UserResponse $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'status' => $user->status,
            'createdAt' => $user->createdAt,
            'updatedAt' => $user->updatedAt,
        ];
    }

    /**
     * @param list<UserResponse> $users
     * @return list<array<string, mixed>>
     */
    public function toArrayList(array $users): array
    {
        return array_map($this->toArray(...), $users);
    }
}
