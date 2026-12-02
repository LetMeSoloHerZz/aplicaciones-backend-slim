<?php

declare(strict_types=1);

namespace App\Infrastructure\Adapters\Out\Persistence\Mappers;

use App\Domain\Enums\UserRole;
use App\Domain\Enums\UserStatus;
use App\Domain\Models\UserModel;
use App\Domain\ValueObjects\PasswordHash;
use App\Domain\ValueObjects\UserEmail;
use App\Domain\ValueObjects\UserId;
use App\Domain\ValueObjects\UserName;
use App\Infrastructure\Adapters\Out\Persistence\Entities\UserEntity;
use DateTimeImmutable;
use DateTimeZone;

final class UserPersistenceMapper
{
    private const DB_DATE_FORMAT = 'Y-m-d H:i:s';

    public function toEntity(UserModel $user): UserEntity
    {
        return new UserEntity(
            $user->id->value(),
            $user->name->value(),
            $user->email->value(),
            $user->passwordHash->value(),
            $user->role->value,
            $user->status->value,
            $this->toDb($user->createdAt),
            $this->toDb($user->updatedAt),
        );
    }

    public function toModel(UserEntity $entity): UserModel
    {
        return new UserModel(
            UserId::fromString($entity->id),
            UserName::fromString($entity->name),
            UserEmail::fromString($entity->email),
            PasswordHash::fromString($entity->passwordHash),
            UserRole::fromInput($entity->role),
            UserStatus::fromInput($entity->status),
            $this->fromDb($entity->createdAt),
            $this->fromDb($entity->updatedAt),
        );
    }

    private function toDb(DateTimeImmutable $date): string
    {
        return $date->setTimezone(new DateTimeZone('UTC'))->format(self::DB_DATE_FORMAT);
    }

    private function fromDb(string $value): DateTimeImmutable
    {
        return new DateTimeImmutable($value, new DateTimeZone('UTC'));
    }
}
