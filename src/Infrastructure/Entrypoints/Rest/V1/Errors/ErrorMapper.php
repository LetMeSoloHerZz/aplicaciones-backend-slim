<?php

declare(strict_types=1);

namespace App\Infrastructure\Entrypoints\Rest\V1\Errors;

use App\Domain\Exceptions\AplicacionAlreadyExistsException;
use App\Domain\Exceptions\AplicacionNotFoundException;
use App\Domain\Exceptions\DomainRuleException;
use App\Domain\Exceptions\ForbiddenException;
use App\Domain\Exceptions\InvalidCredentialsException;
use App\Domain\Exceptions\UnauthorizedException;
use App\Domain\Exceptions\UserAlreadyExistsException;
use App\Domain\Exceptions\UserNotFoundException;
use Slim\Exception\HttpException;
use Slim\Exception\HttpMethodNotAllowedException;
use Slim\Exception\HttpNotFoundException;
use Throwable;

/** Unico lugar donde una excepcion se traduce a codigo HTTP. */
final class ErrorMapper
{
    public function map(Throwable $e, bool $debug = false): ErrorInfo
    {
        return match (true) {
            $e instanceof InvalidRequestException => new ErrorInfo(400, 'BAD_REQUEST', $e->getMessage(), $e->errors()),
            $e instanceof UserNotFoundException,
            $e instanceof AplicacionNotFoundException => new ErrorInfo(404, 'NOT_FOUND', $e->getMessage()),
            $e instanceof UserAlreadyExistsException,
            $e instanceof AplicacionAlreadyExistsException => new ErrorInfo(409, 'CONFLICT', $e->getMessage()),
            $e instanceof InvalidCredentialsException => new ErrorInfo(
                401,
                'INVALID_CREDENTIALS',
                $e->getMessage(),
                [],
                ['WWW-Authenticate' => 'Bearer'],
            ),
            $e instanceof UnauthorizedException => new ErrorInfo(
                401,
                'UNAUTHORIZED',
                $e->getMessage(),
                [],
                ['WWW-Authenticate' => 'Bearer'],
            ),
            $e instanceof ForbiddenException => new ErrorInfo(403, 'FORBIDDEN', $e->getMessage()),
            $e instanceof DomainRuleException => new ErrorInfo(400, 'VALIDATION_ERROR', $e->getMessage()),
            $e instanceof HttpMethodNotAllowedException => new ErrorInfo(
                405,
                'METHOD_NOT_ALLOWED',
                'Method not allowed for this route.',
                [],
                ['Allow' => implode(', ', $e->getAllowedMethods())],
            ),
            $e instanceof HttpNotFoundException => new ErrorInfo(404, 'NOT_FOUND', 'Route not found.'),
            $e instanceof HttpException => new ErrorInfo($e->getCode(), 'HTTP_ERROR', $e->getMessage()),
            default => new ErrorInfo(
                500,
                'INTERNAL_ERROR',
                $debug ? $e->getMessage() : 'Unexpected server error.',
            ),
        };
    }
}
