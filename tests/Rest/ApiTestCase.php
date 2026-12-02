<?php

declare(strict_types=1);

namespace Tests\Rest;

use App\Application\Dto\Command\CreateUserCommand;
use App\Infrastructure\Adapters\Out\Security\JwtSettings;
use App\Infrastructure\Config\ApplicationFactory;
use App\Infrastructure\Config\Services;
use PHPUnit\Framework\TestCase;
use Slim\App;
use Slim\Psr7\Factory\ServerRequestFactory;
use Slim\Psr7\Factory\StreamFactory;
use Tests\Infrastructure\Support\SqliteDatabase;

/**
 * Pruebas HTTP en proceso: la aplicacion Slim real (rutas, middleware, controladores,
 * casos de uso, repositorios PDO sobre SQLite en memoria) sin abrir un puerto.
 */
abstract class ApiTestCase extends TestCase
{
    protected const SECRET = 'secreto-de-pruebas-con-mas-de-32-caracteres-123';
    protected const ADMIN_EMAIL = 'admin@example.com';
    protected const ADMIN_PASSWORD = 'Admin12345';
    protected const USER_EMAIL = 'usuario@example.com';
    protected const USER_PASSWORD = 'Usuario12345';

    protected App $app;
    protected Services $services;

    protected function setUp(): void
    {
        $this->services = new Services(
            SqliteDatabase::create(),
            new JwtSettings(self::SECRET, 900, 'pruebas-http'),
            4,
        );
        $this->app = ApplicationFactory::create($this->services, false);

        $this->services->createUser->execute(
            new CreateUserCommand('Admin Test', self::ADMIN_EMAIL, self::ADMIN_PASSWORD, 'ADMIN')
        );
        $this->services->createUser->execute(
            new CreateUserCommand('Usuario Test', self::USER_EMAIL, self::USER_PASSWORD, 'USER')
        );
    }

    /**
     * @param array<string, mixed>|null $body
     * @return array{status: int, json: mixed, raw: string, headers: array<string, list<string>>}
     */
    protected function call(
        string $method,
        string $uri,
        ?array $body = null,
        ?string $token = null,
        ?string $rawBody = null,
    ): array {
        $request = (new ServerRequestFactory())->createServerRequest($method, 'http://localhost' . $uri);

        if ($body !== null || $rawBody !== null) {
            $payload = $rawBody ?? json_encode($body, JSON_THROW_ON_ERROR);
            $request = $request
                ->withHeader('Content-Type', 'application/json')
                ->withBody((new StreamFactory())->createStream($payload));
        }

        if ($token !== null) {
            $request = $request->withHeader('Authorization', 'Bearer ' . $token);
        }

        $response = $this->app->handle($request);
        $response->getBody()->rewind();
        $raw = (string) $response->getBody();

        return [
            'status' => $response->getStatusCode(),
            'json' => $raw === '' ? null : json_decode($raw, true),
            'raw' => $raw,
            'headers' => $response->getHeaders(),
        ];
    }

    protected function login(string $email, string $password): string
    {
        $result = $this->call('POST', '/api/v1/auth/login', ['email' => $email, 'password' => $password]);
        $this->assertSame(200, $result['status'], 'El login de prueba debe funcionar');

        return $result['json']['accessToken'];
    }

    protected function adminToken(): string
    {
        return $this->login(self::ADMIN_EMAIL, self::ADMIN_PASSWORD);
    }

    protected function userToken(): string
    {
        return $this->login(self::USER_EMAIL, self::USER_PASSWORD);
    }

    /** @return array<string, mixed> */
    protected function aplicacionPayload(string $nombre = 'Visual Studio Code'): array
    {
        return [
            'nombre' => $nombre,
            'proveedor' => 'Microsoft',
            'categoria' => 'DESARROLLO',
            'lenguajePrincipal' => 'TypeScript',
            'lenguajeSecundario' => 'JavaScript',
            'usaBd' => false,
            'requiereConexionRed' => false,
            'numBits' => 64,
            'sistemaOperativo' => 'MULTIPLATAFORMA',
            'requisitosHardware' => '4 GB de RAM',
            'licencia' => 'OPEN_SOURCE',
            'precio' => 0,
            'descripcion' => 'Editor de codigo.',
            'web' => 'https://code.visualstudio.com',
            'correo' => 'soporte@ejemplo.com',
            'tamanoInstalador' => 95.5,
        ];
    }
}
