<?php

declare(strict_types=1);

namespace Tests\Rest;

use App\Application\Dto\Command\CreateUserCommand;

final class AuthApiTest extends ApiTestCase
{
    public function testLoginReturnsJwtAndUserWithoutPassword(): void
    {
        $result = $this->call('POST', '/api/v1/auth/login', [
            'email' => self::ADMIN_EMAIL,
            'password' => self::ADMIN_PASSWORD,
        ]);

        $this->assertSame(200, $result['status']);
        $this->assertSame('Bearer', $result['json']['tokenType']);
        $this->assertSame(900, $result['json']['expiresIn']);
        $this->assertCount(3, explode('.', $result['json']['accessToken']));
        $this->assertSame('ADMIN', $result['json']['user']['role']);
        $this->assertStringNotContainsString('password', strtolower(json_encode($result['json']['user'])));
        $this->assertStringNotContainsString('$2y$', $result['raw']);
    }

    public function testWrongPasswordAndUnknownEmailGiveTheSame401(): void
    {
        $wrong = $this->call('POST', '/api/v1/auth/login', ['email' => self::ADMIN_EMAIL, 'password' => 'Incorrecta1']);
        $unknown = $this->call('POST', '/api/v1/auth/login', ['email' => 'nadie@example.com', 'password' => 'Incorrecta1']);

        $this->assertSame(401, $wrong['status']);
        $this->assertSame(401, $unknown['status']);
        $this->assertSame($wrong['json']['message'], $unknown['json']['message']);
        $this->assertSame('INVALID_CREDENTIALS', $wrong['json']['error']);
    }

    public function testLoginWithMissingFieldsIs400WithDetails(): void
    {
        $result = $this->call('POST', '/api/v1/auth/login', ['email' => self::ADMIN_EMAIL]);

        $this->assertSame(400, $result['status']);
        $this->assertContains('password is required', $result['json']['details']);
    }

    public function testMalformedJsonIs400(): void
    {
        $result = $this->call('POST', '/api/v1/auth/login', null, null, '{esto no es json');

        $this->assertSame(400, $result['status']);
        $this->assertSame('BAD_REQUEST', $result['json']['error']);
    }

    public function testMeReturnsTheOwnerOfTheToken(): void
    {
        $result = $this->call('GET', '/api/v1/auth/me', null, $this->userToken());

        $this->assertSame(200, $result['status']);
        $this->assertSame(self::USER_EMAIL, $result['json']['email']);
        $this->assertSame('USER', $result['json']['role']);
    }

    public function testProtectedRouteWithoutTokenIs401(): void
    {
        $result = $this->call('GET', '/api/v1/users');

        $this->assertSame(401, $result['status']);
        $this->assertSame('UNAUTHORIZED', $result['json']['error']);
        $this->assertSame('Bearer', $result['headers']['WWW-Authenticate'][0]);
    }

    public function testInvalidTokensAreRejected(): void
    {
        $this->assertSame(401, $this->call('GET', '/api/v1/auth/me', null, 'token-basura')['status']);

        $valid = $this->adminToken();
        [$h, $p, $s] = explode('.', $valid);
        $tampered = $h . '.' . $p . '.' . strrev($s);
        $this->assertSame(401, $this->call('GET', '/api/v1/auth/me', null, $tampered)['status']);
    }

    public function testNonBearerAuthorizationHeaderIs401(): void
    {
        $request = (new \Slim\Psr7\Factory\ServerRequestFactory())
            ->createServerRequest('GET', 'http://localhost/api/v1/auth/me')
            ->withHeader('Authorization', 'Basic YWRtaW46YWRtaW4=');

        $response = $this->app->handle($request);

        $this->assertSame(401, $response->getStatusCode());
    }

    public function testTokenOfDeactivatedUserStopsWorking(): void
    {
        $adminToken = $this->adminToken();
        $userToken = $this->userToken();
        $this->assertSame(200, $this->call('GET', '/api/v1/auth/me', null, $userToken)['status']);

        $me = $this->call('GET', '/api/v1/auth/me', null, $userToken)['json'];
        $update = $this->call('PUT', '/api/v1/users/' . $me['id'], [
            'name' => $me['name'], 'email' => $me['email'], 'role' => 'USER', 'status' => 'INACTIVE',
        ], $adminToken);
        $this->assertSame(200, $update['status']);

        $this->assertSame(401, $this->call('GET', '/api/v1/auth/me', null, $userToken)['status']);
        $this->assertSame(401, $this->call('POST', '/api/v1/auth/login', [
            'email' => self::USER_EMAIL, 'password' => self::USER_PASSWORD,
        ])['status']);
    }

    public function testTokenOfDeletedUserStopsWorking(): void
    {
        $this->services->createUser->execute(new CreateUserCommand('Temporal', 'temp@example.com', 'Temporal123'));
        $tempToken = $this->login('temp@example.com', 'Temporal123');
        $id = $this->call('GET', '/api/v1/auth/me', null, $tempToken)['json']['id'];

        $this->assertSame(204, $this->call('DELETE', '/api/v1/users/' . $id, null, $this->adminToken())['status']);

        $this->assertSame(401, $this->call('GET', '/api/v1/auth/me', null, $tempToken)['status']);
    }

    public function testRoleChangeTakesEffectWithoutNewLogin(): void
    {
        $adminToken = $this->adminToken();
        $userToken = $this->userToken();
        $me = $this->call('GET', '/api/v1/auth/me', null, $userToken)['json'];
        $this->assertSame(403, $this->call('GET', '/api/v1/users', null, $userToken)['status']);

        $this->call('PUT', '/api/v1/users/' . $me['id'], [
            'name' => $me['name'], 'email' => $me['email'], 'role' => 'ADMIN', 'status' => 'ACTIVE',
        ], $adminToken);

        $this->assertSame(200, $this->call('GET', '/api/v1/users', null, $userToken)['status']);
    }
}
