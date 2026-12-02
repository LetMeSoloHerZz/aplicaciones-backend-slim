<?php

declare(strict_types=1);

// Crea las tablas (idempotente) en la base configurada por variables de entorno.
//   php bin/migrate.php

use App\Common\Env;
use App\Infrastructure\Adapters\Out\Persistence\Config\ConnectionFactory;
use App\Infrastructure\Adapters\Out\Persistence\Config\DatabaseConfig;
use App\Infrastructure\Adapters\Out\Persistence\SchemaInstaller;

require __DIR__ . '/../vendor/autoload.php';

Env::load(dirname(__DIR__) . '/.env');

try {
    $pdo = (new ConnectionFactory())->createMysql(DatabaseConfig::fromEnv());
    $count = (new SchemaInstaller(dirname(__DIR__) . '/database/schema.sql'))->install($pdo);
    fwrite(STDOUT, "Esquema listo ({$count} sentencias ejecutadas).\n");
} catch (Throwable $e) {
    fwrite(STDERR, 'Migracion fallida: ' . $e->getMessage() . "\n");
    exit(1);
}
