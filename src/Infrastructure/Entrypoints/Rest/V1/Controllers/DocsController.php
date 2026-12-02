<?php

declare(strict_types=1);

namespace App\Infrastructure\Entrypoints\Rest\V1\Controllers;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use RuntimeException;

/** Swagger UI (assets desde cdnjs) y la especificacion OpenAPI. */
final class DocsController
{
    public function __construct(private readonly string $openApiFile)
    {
    }

    public function ui(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $html = <<<'HTML'
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Aplicaciones API - Swagger UI</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/swagger-ui/5.17.14/swagger-ui.css">
</head>
<body>
  <div id="swagger-ui"></div>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/swagger-ui/5.17.14/swagger-ui-bundle.js"></script>
  <script>
    window.onload = function () {
      window.ui = SwaggerUIBundle({
        url: '/openapi.yaml',
        dom_id: '#swagger-ui',
        persistAuthorization: true,
        deepLinking: true
      });
    };
  </script>
</body>
</html>
HTML;

        $response->getBody()->write($html);

        return $response->withHeader('Content-Type', 'text/html; charset=utf-8');
    }

    public function spec(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $yaml = is_file($this->openApiFile) ? file_get_contents($this->openApiFile) : false;

        if ($yaml === false) {
            throw new RuntimeException('OpenAPI specification not found.');
        }

        $response->getBody()->write($yaml);

        return $response->withHeader('Content-Type', 'application/yaml; charset=utf-8');
    }
}
