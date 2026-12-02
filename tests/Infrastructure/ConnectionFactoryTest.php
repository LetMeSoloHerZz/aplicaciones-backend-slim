<?php

declare(strict_types=1);

namespace Tests\Infrastructure;

use App\Infrastructure\Adapters\Out\Persistence\Config\ConnectionFactory;
use App\Infrastructure\Adapters\Out\Persistence\Config\DatabaseConfig;
use PDO;
use PHPUnit\Framework\TestCase;

final class ConnectionFactoryTest extends TestCase
{
    public function testWithoutSslNoTlsOptionsAreAdded(): void
    {
        $options = (new ConnectionFactory())->options(new DatabaseConfig('h', 3306, 'db', 'u', 'p'));

        $this->assertSame(PDO::ERRMODE_EXCEPTION, $options[PDO::ATTR_ERRMODE]);
        $this->assertFalse($options[PDO::ATTR_EMULATE_PREPARES]);
        $this->assertArrayNotHasKey(ConnectionFactory::OPTION_SSL_VERIFY_SERVER_CERT, $options);
    }

    public function testWithSslServerCertificateIsVerified(): void
    {
        $config = new DatabaseConfig('h', 4000, 'db', 'u', 'p', true, '/ruta/ca.pem');

        $options = (new ConnectionFactory())->options($config);

        $this->assertSame('/ruta/ca.pem', $options[ConnectionFactory::OPTION_SSL_CA]);
        $this->assertTrue($options[ConnectionFactory::OPTION_SSL_VERIFY_SERVER_CERT]);
    }

    public function testOptionConstantsMatchPdoMysqlWhenTheExtensionIsLoaded(): void
    {
        if (!defined('PDO::MYSQL_ATTR_SSL_CA')) {
            $this->markTestSkipped('pdo_mysql no esta cargada');
        }

        $this->assertSame(PDO::MYSQL_ATTR_SSL_CA, ConnectionFactory::OPTION_SSL_CA);
        $this->assertSame(PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT, ConnectionFactory::OPTION_SSL_VERIFY_SERVER_CERT);
    }
}
