<?php

declare(strict_types=1);

namespace App\Application\Mappers;

use App\Application\Dto\Response\UserResponse;
use App\Domain\Models\UserModel;
use DateTimeImmutable;
use DateTimeZone;

final class UserMapper
{
    private const DATE_FORMAT = 'Y-m-d\TH:i:s\Z';

    public function toResponse(UserModel $user): UserResponse
    {
        return new UserResponse(
            $user->id->value(),
            $user->name->value(),
            $user->email->value(),
            $user->role->value,
            $user->status->value,
            $this->formatDate($user->createdAt),
            $this->formatDate($user->updatedAt),
        );
    }

    /**
     * @param list<UserModel> $users
     * @return list<UserResponse>
     */
    public function toResponseList(array $users): array
    {
        return array_values(array_map($this->toResponse(...), $users));
    }

    private function formatDate(DateTimeImmutable $date): string
    {
        return $date->setTimezone(new DateTimeZone('UTC'))->format(self::DATE_FORMAT);
    }
}
