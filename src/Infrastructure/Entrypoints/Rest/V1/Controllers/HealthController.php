<?php

declare(strict_types=1);

namespace App\Infrastructure\Entrypoints\Rest\V1\Controllers;

use App\Infrastructure\Entrypoints\Rest\V1\Http\JsonResponder;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

final class HealthController
{
    public function __construct(private readonly JsonResponder $responder)
    {
    }

    public function index(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        return $this->responder->json($response, 200, [
            'service' => 'aplicaciones-backend-slim',
            'version' => 'v1',
            'documentation' => '/docs',
            'openapi' => '/openapi.yaml',
            'health' => '/health',
        ]);
    }

    public function health(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        return $this->responder->json($response, 200, ['status' => 'UP']);
    }
}
