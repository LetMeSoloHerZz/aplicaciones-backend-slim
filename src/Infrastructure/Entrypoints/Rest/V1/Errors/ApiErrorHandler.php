<?php

declare(strict_types=1);

namespace App\Infrastructure\Entrypoints\Rest\V1\Errors;

use App\Infrastructure\Entrypoints\Rest\V1\Http\JsonResponder;
use DateTimeImmutable;
use DateTimeZone;
use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Throwable;

/** Manejador de errores por defecto de Slim: toda falla sale como JSON uniforme. */
final class ApiErrorHandler
{
    public function __construct(
        private readonly ResponseFactoryInterface $responseFactory,
        private readonly ErrorMapper $mapper,
        private readonly JsonResponder $responder,
        private readonly bool $debug = false,
    ) {
    }

    public function __invoke(
        ServerRequestInterface $request,
        Throwable $exception,
        bool $displayErrorDetails,
        bool $logErrors,
        bool $logErrorDetails,
    ): ResponseInterface {
        $info = $this->mapper->map($exception, $this->debug);

        if ($info->status >= 500) {
            error_log(sprintf('%s: %s in %s:%d', $exception::class, $exception->getMessage(), $exception->getFile(), $exception->getLine()));
        }

        $body = [
            'status' => $info->status,
            'error' => $info->code,
            'message' => $info->message,
            'path' => $request->getUri()->getPath(),
            'timestamp' => (new DateTimeImmutable('now', new DateTimeZone('UTC')))->format('Y-m-d\TH:i:s\Z'),
        ];

        if ($info->details !== []) {
            $body['details'] = $info->details;
        }

        $response = $this->responder->json($this->responseFactory->createResponse($info->status), $info->status, $body);

        foreach ($info->headers as $name => $value) {
            $response = $response->withHeader($name, $value);
        }

        return $response;
    }
}
