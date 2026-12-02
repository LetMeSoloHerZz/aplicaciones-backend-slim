<?php

declare(strict_types=1);

namespace App\Infrastructure\Entrypoints\Rest\V1\Routing;

use App\Infrastructure\Entrypoints\Rest\V1\Controllers\AplicacionController;
use App\Infrastructure\Entrypoints\Rest\V1\Controllers\AuthController;
use App\Infrastructure\Entrypoints\Rest\V1\Controllers\DocsController;
use App\Infrastructure\Entrypoints\Rest\V1\Controllers\HealthController;
use App\Infrastructure\Entrypoints\Rest\V1\Controllers\UserController;
use App\Infrastructure\Entrypoints\Rest\V1\Middleware\JwtAuthMiddleware;
use App\Infrastructure\Entrypoints\Rest\V1\Middleware\RequireRoleMiddleware;
use Slim\App;
use Slim\Interfaces\RouteCollectorProxyInterface;

/**
 * Mapa de rutas y de proteccion:
 *   publicas ........... /, /health, /docs, /openapi.yaml, POST /api/v1/auth/login
 *   con JWT (cualquier rol) ... GET /auth/me, GET /aplicaciones, GET /aplicaciones/{id}
 *   con JWT + rol ADMIN ....... /users/**, POST|PUT|DELETE /aplicaciones/**
 */
final class Routes
{
    public function __construct(
        private readonly HealthController $health,
        private readonly DocsController $docs,
        private readonly AuthController $auth,
        private readonly UserController $users,
        private readonly AplicacionController $aplicaciones,
        private readonly JwtAuthMiddleware $jwtAuth,
        private readonly RequireRoleMiddleware $adminOnly,
    ) {
    }

    public function register(App $app): void
    {
        // Variables locales: Slim puede reasignar $this de los closures de grupo.
        $health = $this->health;
        $docs = $this->docs;
        $auth = $this->auth;
        $users = $this->users;
        $aplicaciones = $this->aplicaciones;
        $jwtAuth = $this->jwtAuth;
        $adminOnly = $this->adminOnly;

        $app->get('/', [$health, 'index']);
        $app->get('/health', [$health, 'health']);
        $app->get('/docs', [$docs, 'ui']);
        $app->get('/openapi.yaml', [$docs, 'spec']);

        $app->group('/api/v1', function (RouteCollectorProxyInterface $v1) use (
            $auth,
            $users,
            $aplicaciones,
            $jwtAuth,
            $adminOnly,
        ): void {
            // Publica: entrega el JWT.
            $v1->post('/auth/login', [$auth, 'login']);

            // Todo lo de este grupo exige un JWT valido.
            $v1->group('', function (RouteCollectorProxyInterface $secured) use (
                $auth,
                $users,
                $aplicaciones,
                $adminOnly,
            ): void {
                $secured->get('/auth/me', [$auth, 'me']);
                $secured->get('/aplicaciones', [$aplicaciones, 'list']);
                $secured->get('/aplicaciones/{id}', [$aplicaciones, 'get']);

                // Y lo de este subgrupo, ademas, el rol ADMIN.
                $secured->group('', function (RouteCollectorProxyInterface $admin) use (
                    $users,
                    $aplicaciones,
                ): void {
                    $admin->get('/users', [$users, 'list']);
                    $admin->post('/users', [$users, 'create']);
                    $admin->get('/users/{id}', [$users, 'get']);
                    $admin->put('/users/{id}', [$users, 'update']);
                    $admin->delete('/users/{id}', [$users, 'delete']);

                    $admin->post('/aplicaciones', [$aplicaciones, 'create']);
                    $admin->put('/aplicaciones/{id}', [$aplicaciones, 'update']);
                    $admin->delete('/aplicaciones/{id}', [$aplicaciones, 'delete']);
                })->add($adminOnly);
            })->add($jwtAuth);
        });
    }
}
