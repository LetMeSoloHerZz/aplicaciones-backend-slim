<?php

declare(strict_types=1);

namespace Tests\Infrastructure;

use App\Application\Dto\Command\LoginCommand;
use App\Domain\Exceptions\InvalidUserException;
use App\Infrastructure\Adapters\Out\Security\JwtSettings;
use App\Infrastructure\Config\AdminSeeder;
use App\Infrastructure\Config\Services;
use PHPUnit\Framework\TestCase;
use Tests\Infrastructure\Support\SqliteDatabase;

final class AdminSeederTest extends TestCase
{
    private Services $services;
    private AdminSeeder $seeder;

    protected function setUp(): void
    {
        $this->services = new Services(
            SqliteDatabase::create(),
            new JwtSettings('secreto-de-pruebas-con-mas-de-32-caracteres-123', 900, 'pruebas'),
            4,
        );
        $this->seeder = new AdminSeeder($this->services);
    }

    public function testCreatesAnAdminWhoCanLogIn(): void
    {
        $this->assertTrue($this->seeder->seed('Admin', 'admin@example.com', 'Admin12345'));

        $login = $this->services->login->execute(new LoginCommand('admin@example.com', 'Admin12345'));

        $this->assertSame('ADMIN', $login->user->role);
    }

    public function testIsIdempotent(): void
    {
        $this->assertTrue($this->seeder->seed('Admin', 'admin@example.com', 'Admin12345'));
        $this->assertFalse($this->seeder->seed('Admin', 'admin@example.com', 'OtraClave123'));
        $this->assertCount(1, $this->services->getAllUsers->execute());
    }

    public function testRejectsWeakPassword(): void
    {
        $this->expectException(InvalidUserException::class);

        $this->seeder->seed('Admin', 'admin@example.com', 'debil');
    }
}
