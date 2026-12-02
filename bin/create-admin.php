<?php

declare(strict_types=1);

// Crea (o confirma) el usuario administrador a partir de variables de entorno:
//   ADMIN_NAME (opcional), ADMIN_EMAIL, ADMIN_PASSWORD
// La clave nunca se imprime ni se guarda en el repositorio.

use App\Common\Env;
use App\Infrastructure\Adapters\Out\Persistence\Config\ConnectionFactory;
use App\Infrastructure\Adapters\Out\Persistence\Config\DatabaseConfig;
use App\Infrastructure\Adapters\Out\Security\JwtSettings;
use App\Infrastructure\Config\AdminSeeder;
use App\Infrastructure\Config\Services;

require __DIR__ . '/../vendor/autoload.php';

Env::load(dirname(__DIR__) . '/.env');

$email = Env::get('ADMIN_EMAIL');
$password = Env::get('ADMIN_PASSWORD');

if ($email === null || $password === null) {
    fwrite(STDERR, "Defina ADMIN_EMAIL y ADMIN_PASSWORD en el entorno.\n");
    exit(1);
}

try {
    $pdo = (new ConnectionFactory())->createMysql(DatabaseConfig::fromEnv());
    $services = new Services($pdo, JwtSettings::fromEnv());
    $created = (new AdminSeeder($services))->seed(Env::get('ADMIN_NAME', 'Administrador') ?? 'Administrador', $email, $password);
    fwrite(STDOUT, $created ? "Administrador creado: {$email}\n" : "El administrador {$email} ya existia.\n");
} catch (Throwable $e) {
    fwrite(STDERR, 'No se pudo crear el administrador: ' . $e->getMessage() . "\n");
    exit(1);
}
