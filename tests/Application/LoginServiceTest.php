<?php

declare(strict_types=1);

namespace Tests\Application;

use App\Application\Dto\Command\CreateUserCommand;
use App\Application\Dto\Command\LoginCommand;
use App\Application\Mappers\UserMapper;
use App\Application\Services\CreateUserService;
use App\Application\Services\LoginService;
use App\Domain\Enums\UserStatus;
use App\Domain\Exceptions\InvalidCredentialsException;
use PHPUnit\Framework\TestCase;
use Tests\Application\Fakes\FakePasswordHasher;
use Tests\Application\Fakes\FakeTokenIssuer;
use Tests\Application\Fakes\InMemoryUserRepository;

final class LoginServiceTest extends TestCase
{
    private InMemoryUserRepository $users;
    private LoginService $login;

    protected function setUp(): void
    {
        $this->users = new InMemoryUserRepository();
        $hasher = new FakePasswordHasher();
        $mapper = new UserMapper();

        (new CreateUserService($this->users, $this->users, $hasher, $mapper))
            ->execute(new CreateUserCommand('Ana Perez', 'ana@example.com', 'Secreta123', 'ADMIN'));

        $this->login = new LoginService($this->users, $hasher, new FakeTokenIssuer(), $mapper);
    }

    public function testValidCredentialsReturnTokenAndUserWithoutPassword(): void
    {
        $response = $this->login->execute(new LoginCommand('ANA@example.com', 'Secreta123'));

        $this->assertStringContainsString('token-for-', $response->accessToken);
        $this->assertSame('Bearer', $response->tokenType);
        $this->assertSame(900, $response->expiresIn);
        $this->assertSame('ADMIN', $response->user->role);
        $this->assertFalse(property_exists($response->user, 'password'));
        $this->assertFalse(property_exists($response->user, 'passwordHash'));
    }

    public function testWrongPasswordIsRejected(): void
    {
        $this->expectException(InvalidCredentialsException::class);

        $this->login->execute(new LoginCommand('ana@example.com', 'Otra12345'));
    }

    public function testUnknownEmailGetsSameError(): void
    {
        $this->expectException(InvalidCredentialsException::class);
        $this->expectExceptionMessage('Invalid email or password');

        $this->login->execute(new LoginCommand('nadie@example.com', 'Secreta123'));
    }

    public function testMalformedEmailIsReportedAsInvalidCredentials(): void
    {
        $this->expectException(InvalidCredentialsException::class);

        $this->login->execute(new LoginCommand('no-es-un-correo', 'Secreta123'));
    }

    public function testInactiveUserCannotLogin(): void
    {
        $user = $this->users->getAll()[0];
        $this->users->update($user->update(
            $user->name,
            $user->email,
            null,
            $user->role,
            UserStatus::INACTIVE,
        ));

        $this->expectException(InvalidCredentialsException::class);

        $this->login->execute(new LoginCommand('ana@example.com', 'Secreta123'));
    }
}
