<?php

declare(strict_types=1);

namespace App\Infrastructure\Entrypoints\Rest\V1\Http;

use Psr\Http\Message\ResponseInterface;

final class JsonResponder
{
    public function json(ResponseInterface $response, int $status, mixed $data): ResponseInterface
    {
        $response->getBody()->write(
            json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR)
        );

        return $response
            ->withStatus($status)
            ->withHeader('Content-Type', 'application/json; charset=utf-8');
    }

    public function noContent(ResponseInterface $response): ResponseInterface
    {
        return $response->withStatus(204);
    }
}
