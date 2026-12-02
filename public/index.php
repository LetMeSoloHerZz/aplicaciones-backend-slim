<?php

declare(strict_types=1);

use App\Common\Env;
use App\Infrastructure\Adapters\Out\Persistence\Config\ConnectionFactory;
use App\Infrastructure\Adapters\Out\Persistence\Config\DatabaseConfig;
use App\Infrastructure\Adapters\Out\Security\JwtSettings;
use App\Infrastructure\Config\ApplicationFactory;
use App\Infrastructure\Config\Services;

require __DIR__ . '/../vendor/autoload.php';

Env::load(dirname(__DIR__) . '/.env');

try {
    $pdo = (new ConnectionFactory())->createMysql(DatabaseConfig::fromEnv());
    $services = new Services($pdo, JwtSettings::fromEnv());
    $app = ApplicationFactory::create($services, Env::bool('APP_DEBUG', false));
} catch (Throwable $e) {
    // Configuracion o base de datos no disponible: respuesta JSON limpia, sin secretos.
    error_log('Startup failure: ' . $e::class . ': ' . $e->getMessage());
    http_response_code(503);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['status' => 503, 'error' => 'SERVICE_UNAVAILABLE', 'message' => 'Service is not available.']);
    exit;
}

$app->run();
