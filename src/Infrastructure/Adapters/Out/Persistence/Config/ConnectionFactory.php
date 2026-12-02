<?php

declare(strict_types=1);

namespace App\Infrastructure\Adapters\Out\Persistence\Config;

use PDO;

final class ConnectionFactory
{
    /** Bundle de certificados raiz de Debian/Ubuntu (imagen Docker y CI). */
    private const SYSTEM_CA_BUNDLE = '/etc/ssl/certs/ca-certificates.crt';

    /**
     * Valores de PDO::MYSQL_ATTR_SSL_CA y PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT.
     * Se fijan aqui para poder construir y probar las opciones aunque la extension
     * pdo_mysql no este cargada (p. ej. en la imagen php:cli de las pruebas).
     */
    public const OPTION_SSL_CA = 1009;
    public const OPTION_SSL_VERIFY_SERVER_CERT = 1014;

    public function createMysql(DatabaseConfig $config): PDO
    {
        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=%s',
            $config->host,
            $config->port,
            $config->database,
            $config->charset,
        );

        return new PDO($dsn, $config->username, $config->password, $this->options($config));
    }

    /** Conexion SQLite (pruebas): memoria por defecto. */
    public function createSqlite(string $path = ':memory:'): PDO
    {
        $pdo = new PDO('sqlite:' . $path, null, null, $this->baseOptions());
        $pdo->exec('PRAGMA foreign_keys = ON');

        return $pdo;
    }

    /** @return array<int, mixed> */
    public function options(DatabaseConfig $config): array
    {
        $options = $this->baseOptions();

        if (!$config->ssl) {
            return $options;
        }

        $ca = $config->sslCa;
        if ($ca === '' && is_file(self::SYSTEM_CA_BUNDLE)) {
            $ca = self::SYSTEM_CA_BUNDLE;
        }

        // Con mysqlnd, definir el CA es lo que activa TLS en el cliente (TiDB Cloud lo exige).
        if ($ca !== '') {
            $options[self::OPTION_SSL_CA] = $ca;
        }
        $options[self::OPTION_SSL_VERIFY_SERVER_CERT] = true;

        return $options;
    }

    /** @return array<int, mixed> */
    private function baseOptions(): array
    {
        return [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
    }
}
