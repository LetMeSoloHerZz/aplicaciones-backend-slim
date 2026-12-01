<?php

declare(strict_types=1);

namespace App\Application\Services;

use App\Application\Mappers\UserMapper;
use App\Application\Ports\In\GetAllUsersUseCase;
use App\Domain\Ports\Out\GetAllUsersPort;

final class GetAllUsersService implements GetAllUsersUseCase
{
    public function __construct(
        private readonly GetAllUsersPort $getAllUsers,
        private readonly UserMapper $mapper,
    ) {
    }

    public function execute(): array
    {
        return $this->mapper->toResponseList($this->getAllUsers->getAll());
    }
}
