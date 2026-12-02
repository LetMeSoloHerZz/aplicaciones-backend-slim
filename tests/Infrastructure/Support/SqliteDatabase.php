<?php

declare(strict_types=1);

namespace Tests\Infrastructure\Support;

use App\Infrastructure\Adapters\Out\Persistence\Config\ConnectionFactory;
use App\Infrastructure\Adapters\Out\Persistence\SchemaInstaller;
use PDO;

/** SQLite en memoria con el mismo database/schema.sql que usa MySQL/TiDB. */
final class SqliteDatabase
{
    public static function create(): PDO
    {
        $pdo = (new ConnectionFactory())->createSqlite();
        (new SchemaInstaller(dirname(__DIR__, 3) . '/database/schema.sql'))->install($pdo);

        return $pdo;
    }
}
