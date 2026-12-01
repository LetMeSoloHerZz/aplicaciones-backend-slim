<?php

declare(strict_types=1);

namespace App\Application\Services;

use App\Application\Dto\Query\GetUserByIdQuery;
use App\Application\Dto\Response\UserResponse;
use App\Application\Mappers\UserMapper;
use App\Application\Ports\In\GetUserByIdUseCase;
use App\Domain\Exceptions\UserNotFoundException;
use App\Domain\Ports\Out\GetUserByIdPort;
use App\Domain\ValueObjects\UserId;

final class GetUserByIdService implements GetUserByIdUseCase
{
    public function __construct(
        private readonly GetUserByIdPort $getUserById,
        private readonly UserMapper $mapper,
    ) {
    }

    public function execute(GetUserByIdQuery $query): UserResponse
    {
        $id = UserId::fromString($query->id);
        $user = $this->getUserById->getById($id);

        if ($user === null) {
            throw UserNotFoundException::becauseIdWasNotFound($id->value());
        }

        return $this->mapper->toResponse($user);
    }
}
