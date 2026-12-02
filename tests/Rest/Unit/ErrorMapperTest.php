<?php

declare(strict_types=1);

namespace Tests\Rest\Unit;

use App\Domain\Exceptions\AplicacionAlreadyExistsException;
use App\Domain\Exceptions\AplicacionNotFoundException;
use App\Domain\Exceptions\ForbiddenException;
use App\Domain\Exceptions\InvalidAplicacionException;
use App\Domain\Exceptions\InvalidCredentialsException;
use App\Domain\Exceptions\InvalidUserException;
use App\Domain\Exceptions\UnauthorizedException;
use App\Domain\Exceptions\UserAlreadyExistsException;
use App\Domain\Exceptions\UserNotFoundException;
use App\Infrastructure\Entrypoints\Rest\V1\Errors\ErrorMapper;
use PHPUnit\Framework\TestCase;
use RuntimeException;

final class ErrorMapperTest extends TestCase
{
    public function testEachExceptionMapsToItsHttpStatus(): void
    {
        $mapper = new ErrorMapper();

        $cases = [
            [InvalidUserException::becauseFieldIsEmpty('name'), 400, 'VALIDATION_ERROR'],
            [InvalidAplicacionException::becauseBitsAreInvalid(16), 400, 'VALIDATION_ERROR'],
            [InvalidCredentialsException::becauseCredentialsAreWrong(), 401, 'INVALID_CREDENTIALS'],
            [UnauthorizedException::becauseTokenIsMissing(), 401, 'UNAUTHORIZED'],
            [UnauthorizedException::becauseTokenIsInvalid(), 401, 'UNAUTHORIZED'],
            [ForbiddenException::becauseRoleIsNotAllowed('USER'), 403, 'FORBIDDEN'],
            [UserNotFoundException::becauseIdWasNotFound('x'), 404, 'NOT_FOUND'],
            [AplicacionNotFoundException::becauseIdWasNotFound('x'), 404, 'NOT_FOUND'],
            [UserAlreadyExistsException::becauseEmailAlreadyExists('a@b.com'), 409, 'CONFLICT'],
            [AplicacionAlreadyExistsException::becauseNombreAlreadyExists('App'), 409, 'CONFLICT'],
        ];

        foreach ($cases as [$exception, $status, $code]) {
            $info = $mapper->map($exception);

            $this->assertSame($status, $info->status, $exception::class);
            $this->assertSame($code, $info->code, $exception::class);
        }
    }

    public function test401AsksForBearerCredentials(): void
    {
        $info = (new ErrorMapper())->map(UnauthorizedException::becauseTokenIsMissing());

        $this->assertSame('Bearer', $info->headers['WWW-Authenticate']);
    }

    public function testUnexpectedErrorHidesInternalDetailsUnlessDebug(): void
    {
        $mapper = new ErrorMapper();
        $secret = new RuntimeException('SQLSTATE[HY000] password=abc');

        $hidden = $mapper->map($secret, false);
        $shown = $mapper->map($secret, true);

        $this->assertSame(500, $hidden->status);
        $this->assertSame('Unexpected server error.', $hidden->message);
        $this->assertStringContainsString('SQLSTATE', $shown->message);
    }
}
