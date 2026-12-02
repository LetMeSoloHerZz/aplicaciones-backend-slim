<?php

declare(strict_types=1);

namespace Tests\Rest;

final class UsersApiTest extends ApiTestCase
{
    public function testAdminListsUsersWithoutAnyPasswordData(): void
    {
        $result = $this->call('GET', '/api/v1/users', null, $this->adminToken());

        $this->assertSame(200, $result['status']);
        $this->assertCount(2, $result['json']);
        $this->assertStringNotContainsString('$2y$', $result['raw']);
        $this->assertStringNotContainsString('password', strtolower($result['raw']));
    }

    public function testRegularUserIsForbiddenFromEveryUserOperation(): void
    {
        $token = $this->userToken();
        $id = '11111111-1111-4111-8111-111111111111';

        $this->assertSame(403, $this->call('GET', '/api/v1/users', null, $token)['status']);
        $this->assertSame(403, $this->call('GET', '/api/v1/users/' . $id, null, $token)['status']);
        $this->assertSame(403, $this->call('POST', '/api/v1/users', [
            'name' => 'Otro', 'email' => 'otro@example.com', 'password' => 'Otro12345',
        ], $token)['status']);
        $this->assertSame(403, $this->call('PUT', '/api/v1/users/' . $id, [
            'name' => 'Otro', 'email' => 'otro@example.com', 'role' => 'USER', 'status' => 'ACTIVE',
        ], $token)['status']);
        $this->assertSame(403, $this->call('DELETE', '/api/v1/users/' . $id, null, $token)['status']);

        $forbidden = $this->call('GET', '/api/v1/users', null, $token);
        $this->assertSame('FORBIDDEN', $forbidden['json']['error']);
    }

    public function testAdminCreatesUserAndNewUserCanLogIn(): void
    {
        $created = $this->call('POST', '/api/v1/users', [
            'name' => 'Nuevo Usuario',
            'email' => 'Nuevo@Example.com',
            'password' => 'Nuevo12345',
        ], $this->adminToken());

        $this->assertSame(201, $created['status']);
        $this->assertSame('nuevo@example.com', $created['json']['email']);
        $this->assertSame('USER', $created['json']['role']);
        $this->assertSame('ACTIVE', $created['json']['status']);
        $this->assertSame('/api/v1/users/' . $created['json']['id'], $created['headers']['Location'][0]);
        $this->assertStringNotContainsString('password', strtolower($created['raw']));

        $this->assertNotEmpty($this->login('nuevo@example.com', 'Nuevo12345'));
    }

    public function testCreateRejectsDuplicateEmailWeakPasswordAndBadRole(): void
    {
        $token = $this->adminToken();

        $duplicate = $this->call('POST', '/api/v1/users', [
            'name' => 'Copia', 'email' => self::ADMIN_EMAIL, 'password' => 'Copia12345',
        ], $token);
        $weak = $this->call('POST', '/api/v1/users', [
            'name' => 'Debil', 'email' => 'debil@example.com', 'password' => 'corta',
        ], $token);
        $badRole = $this->call('POST', '/api/v1/users', [
            'name' => 'Raro', 'email' => 'raro@example.com', 'password' => 'Raro12345', 'role' => 'ROOT',
        ], $token);

        $this->assertSame(409, $duplicate['status']);
        $this->assertSame('CONFLICT', $duplicate['json']['error']);
        $this->assertSame(400, $weak['status']);
        $this->assertSame(400, $badRole['status']);
    }

    public function testAdminGetsUpdatesAndDeletesAUser(): void
    {
        $token = $this->adminToken();
        $created = $this->call('POST', '/api/v1/users', [
            'name' => 'Para Editar', 'email' => 'editar@example.com', 'password' => 'Editar12345',
        ], $token)['json'];

        $found = $this->call('GET', '/api/v1/users/' . $created['id'], null, $token);
        $this->assertSame(200, $found['status']);
        $this->assertSame('Para Editar', $found['json']['name']);

        $updated = $this->call('PUT', '/api/v1/users/' . $created['id'], [
            'name' => 'Editado', 'email' => 'editar@example.com', 'role' => 'ADMIN', 'status' => 'ACTIVE',
        ], $token);
        $this->assertSame(200, $updated['status']);
        $this->assertSame('Editado', $updated['json']['name']);
        $this->assertSame('ADMIN', $updated['json']['role']);
        // No se envio password: la clave anterior sigue sirviendo.
        $this->assertNotEmpty($this->login('editar@example.com', 'Editar12345'));

        $this->assertSame(204, $this->call('DELETE', '/api/v1/users/' . $created['id'], null, $token)['status']);
        $this->assertSame(404, $this->call('GET', '/api/v1/users/' . $created['id'], null, $token)['status']);
    }

    public function testUpdateCanChangePasswordAndRejectsAnotherUsersEmail(): void
    {
        $token = $this->adminToken();
        $user = $this->call('GET', '/api/v1/auth/me', null, $this->userToken())['json'];

        $changed = $this->call('PUT', '/api/v1/users/' . $user['id'], [
            'name' => $user['name'], 'email' => $user['email'], 'password' => 'ClaveNueva99',
            'role' => 'USER', 'status' => 'ACTIVE',
        ], $token);
        $this->assertSame(200, $changed['status']);
        $this->assertNotEmpty($this->login(self::USER_EMAIL, 'ClaveNueva99'));
        $this->assertSame(401, $this->call('POST', '/api/v1/auth/login', [
            'email' => self::USER_EMAIL, 'password' => self::USER_PASSWORD,
        ])['status']);

        $conflict = $this->call('PUT', '/api/v1/users/' . $user['id'], [
            'name' => $user['name'], 'email' => self::ADMIN_EMAIL, 'role' => 'USER', 'status' => 'ACTIVE',
        ], $token);
        $this->assertSame(409, $conflict['status']);
    }

    public function testUnknownAndMalformedIdsAreHandled(): void
    {
        $token = $this->adminToken();

        $this->assertSame(404, $this->call('GET', '/api/v1/users/22222222-2222-4222-8222-222222222222', null, $token)['status']);
        $this->assertSame(400, $this->call('GET', '/api/v1/users/no-es-uuid', null, $token)['status']);
        $this->assertSame(404, $this->call('DELETE', '/api/v1/users/22222222-2222-4222-8222-222222222222', null, $token)['status']);
    }
}
