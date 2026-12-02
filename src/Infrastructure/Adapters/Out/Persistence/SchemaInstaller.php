<?php

declare(strict_types=1);

namespace App\Infrastructure\Adapters\Out\Persistence;

use PDO;
use RuntimeException;

/** Ejecuta database/schema.sql sentencia por sentencia (sirve en MySQL/TiDB y SQLite). */
final class SchemaInstaller
{
    public function __construct(private readonly string $schemaFile)
    {
    }

    public function install(PDO $pdo): int
    {
        $sql = file_get_contents($this->schemaFile);

        if ($sql === false) {
            throw new RuntimeException('No se pudo leer el esquema: ' . $this->schemaFile);
        }

        $lines = array_filter(
            explode("\n", $sql),
            static fn (string $line): bool => !str_starts_with(trim($line), '--'),
        );

        $executed = 0;
        foreach (explode(';', implode("\n", $lines)) as $statement) {
            $statement = trim($statement);

            if ($statement === '') {
                continue;
            }

            $pdo->exec($statement);
            $executed++;
        }

        return $executed;
    }
}
