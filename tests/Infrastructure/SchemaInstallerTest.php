<?php

declare(strict_types=1);

namespace Tests\Infrastructure;

use App\Infrastructure\Adapters\Out\Persistence\Config\ConnectionFactory;
use App\Infrastructure\Adapters\Out\Persistence\SchemaInstaller;
use PHPUnit\Framework\TestCase;

final class SchemaInstallerTest extends TestCase
{
    public function testInstallCreatesTablesAndIsIdempotent(): void
    {
        $pdo = (new ConnectionFactory())->createSqlite();
        $installer = new SchemaInstaller(dirname(__DIR__, 2) . '/database/schema.sql');

        $this->assertSame(2, $installer->install($pdo));
        $this->assertSame(2, $installer->install($pdo));

        $tables = $pdo->query("SELECT name FROM sqlite_master WHERE type = 'table' ORDER BY name")
            ->fetchAll(\PDO::FETCH_COLUMN);

        $this->assertContains('users', $tables);
        $this->assertContains('aplicaciones', $tables);
    }
}
