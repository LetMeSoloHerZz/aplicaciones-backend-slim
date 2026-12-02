<?php

declare(strict_types=1);

namespace App\Infrastructure\Config;

use App\Domain\Enums\UserRole;
use App\Infrastructure\Entrypoints\Rest\V1\Controllers\AplicacionController;
use App\Infrastructure\Entrypoints\Rest\V1\Controllers\AuthController;
use App\Infrastructure\Entrypoints\Rest\V1\Controllers\DocsController;
use App\Infrastructure\Entrypoints\Rest\V1\Controllers\HealthController;
use App\Infrastructure\Entrypoints\Rest\V1\Controllers\UserController;
use App\Infrastructure\Entrypoints\Rest\V1\Errors\ApiErrorHandler;
use App\Infrastructure\Entrypoints\Rest\V1\Errors\ErrorMapper;
use App\Infrastructure\Entrypoints\Rest\V1\Http\JsonResponder;
use App\Infrastructure\Entrypoints\Rest\V1\Mappers\AplicacionRestMapper;
use App\Infrastructure\Entrypoints\Rest\V1\Mappers\AuthRestMapper;
use App\Infrastructure\Entrypoints\Rest\V1\Mappers\UserRestMapper;
use App\Infrastructure\Entrypoints\Rest\V1\Middleware\JwtAuthMiddleware;
use App\Infrastructure\Entrypoints\Rest\V1\Middleware\RequireRoleMiddleware;
use App\Infrastructure\Entrypoints\Rest\V1\Routing\Routes;
use Slim\App;
use Slim\Factory\AppFactory;

final class ApplicationFactory
{
    public static function create(Services $services, bool $debug = false, ?string $openApiFile = null): App
    {
        $app = AppFactory::create();
        $responder = new JsonResponder();

        $userMapper = new UserRestMapper();

        $routes = new Routes(
            new HealthController($responder),
            new DocsController($openApiFile ?? dirname(__DIR__, 3) . '/openapi/openapi.yaml'),
            new AuthController(
                $services->login,
                $services->getUserById,
                new AuthRestMapper($userMapper),
                $userMapper,
                $responder,
            ),
            new UserController(
                $services->createUser,
                $services->updateUser,
                $services->deleteUser,
                $services->getUserById,
                $services->getAllUsers,
                $userMapper,
                $responder,
            ),
            new AplicacionController(
                $services->createAplicacion,
                $services->updateAplicacion,
                $services->deleteAplicacion,
                $services->getAplicacionById,
                $services->getAllAplicaciones,
                new AplicacionRestMapper(),
                $responder,
            ),
            new JwtAuthMiddleware($services->tokenVerifier, $services->userLookup),
            new RequireRoleMiddleware(UserRole::ADMIN),
        );
        $routes->register($app);

        // Orden de Slim: el ultimo middleware agregado es el mas externo.
        $app->addRoutingMiddleware();
        $app->addBodyParsingMiddleware();
        $errorMiddleware = $app->addErrorMiddleware($debug, false, false);
        $errorMiddleware->setDefaultErrorHandler(
            new ApiErrorHandler($app->getResponseFactory(), new ErrorMapper(), $responder, $debug)
        );

        return $app;
    }
}
