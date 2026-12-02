<?php

declare(strict_types=1);

namespace App\Infrastructure\Adapters\Out\Persistence\Config;

use App\Common\Env;

final readonly class DatabaseConfig
{
    public function __construct(
        public string $host,
        public int $port,
        public string $database,
        public string $username,
        public string $password,
        public bool $ssl = false,
        public string $sslCa = '',
        public string $charset = 'utf8mb4',
    ) {
    }

    /** DB_SSL_MODE=REQUIRED (o VERIFY_*) activa TLS; DISABLED lo apaga. */
    public static function fromEnv(): self
    {
        $sslMode = strtoupper(Env::get('DB_SSL_MODE', 'DISABLED') ?? 'DISABLED');

        return new self(
            Env::get('DB_HOST', '127.0.0.1') ?? '127.0.0.1',
            (int) (Env::get('DB_PORT', '3306') ?? '3306'),
            Env::get('DB_NAME', 'aplicaciones_slim') ?? 'aplicaciones_slim',
            Env::get('DB_USERNAME', 'root') ?? 'root',
            Env::get('DB_PASSWORD', '') ?? '',
            $sslMode !== 'DISABLED',
            Env::get('DB_SSL_CA', '') ?? '',
        );
    }
}
