<?php

declare(strict_types=1);

namespace Tests\Rest;

final class AplicacionesApiTest extends ApiTestCase
{
    public function testAdminCreatesReadsUpdatesAndDeletes(): void
    {
        $token = $this->adminToken();

        $created = $this->call('POST', '/api/v1/aplicaciones', $this->aplicacionPayload(), $token);
        $this->assertSame(201, $created['status']);
        $id = $created['json']['id'];
        $this->assertSame('/api/v1/aplicaciones/' . $id, $created['headers']['Location'][0]);
        $this->assertSame('Visual Studio Code', $created['json']['nombre']);
        $this->assertSame(95.5, $created['json']['tamanoInstalador']);

        $found = $this->call('GET', '/api/v1/aplicaciones/' . $id, null, $token);
        $this->assertSame(200, $found['status']);
        $this->assertSame('OPEN_SOURCE', $found['json']['licencia']);

        $payload = $this->aplicacionPayload('VS Code Pro');
        $payload['licencia'] = 'COMERCIAL';
        $payload['precio'] = 49.9;
        $updated = $this->call('PUT', '/api/v1/aplicaciones/' . $id, $payload, $token);
        $this->assertSame(200, $updated['status']);
        $this->assertSame('VS Code Pro', $updated['json']['nombre']);
        $this->assertSame(49.9, $updated['json']['precio']);

        $this->assertSame(204, $this->call('DELETE', '/api/v1/aplicaciones/' . $id, null, $token)['status']);
        $this->assertSame(404, $this->call('GET', '/api/v1/aplicaciones/' . $id, null, $token)['status']);
    }

    public function testRegularUserCanReadButNotWrite(): void
    {
        $adminToken = $this->adminToken();
        $userToken = $this->userToken();
        $id = $this->call('POST', '/api/v1/aplicaciones', $this->aplicacionPayload(), $adminToken)['json']['id'];

        // Operacion permitida para el rol USER.
        $list = $this->call('GET', '/api/v1/aplicaciones', null, $userToken);
        $this->assertSame(200, $list['status']);
        $this->assertCount(1, $list['json']);
        $this->assertSame(200, $this->call('GET', '/api/v1/aplicaciones/' . $id, null, $userToken)['status']);

        // Operaciones rechazadas por falta de permisos.
        $this->assertSame(403, $this->call('POST', '/api/v1/aplicaciones', $this->aplicacionPayload('Otra'), $userToken)['status']);
        $this->assertSame(403, $this->call('PUT', '/api/v1/aplicaciones/' . $id, $this->aplicacionPayload(), $userToken)['status']);
        $this->assertSame(403, $this->call('DELETE', '/api/v1/aplicaciones/' . $id, null, $userToken)['status']);

        // Y la aplicacion sigue intacta.
        $this->assertSame(200, $this->call('GET', '/api/v1/aplicaciones/' . $id, null, $adminToken)['status']);
    }

    public function testEveryEndpointRequiresAToken(): void
    {
        $id = '11111111-1111-4111-8111-111111111111';

        $this->assertSame(401, $this->call('GET', '/api/v1/aplicaciones')['status']);
        $this->assertSame(401, $this->call('GET', '/api/v1/aplicaciones/' . $id)['status']);
        $this->assertSame(401, $this->call('POST', '/api/v1/aplicaciones', $this->aplicacionPayload())['status']);
        $this->assertSame(401, $this->call('PUT', '/api/v1/aplicaciones/' . $id, $this->aplicacionPayload())['status']);
        $this->assertSame(401, $this->call('DELETE', '/api/v1/aplicaciones/' . $id)['status']);
    }

    public function testBusinessRulesAreEnforcedWith400(): void
    {
        $token = $this->adminToken();

        $bits = $this->aplicacionPayload('Bits');
        $bits['numBits'] = 16;

        $languages = $this->aplicacionPayload('Lenguajes');
        $languages['lenguajeSecundario'] = 'typescript';

        $freeWithPrice = $this->aplicacionPayload('Gratis con precio');
        $freeWithPrice['licencia'] = 'GRATUITA';
        $freeWithPrice['precio'] = 5;

        $commercialWithoutPrice = $this->aplicacionPayload('Comercial gratis');
        $commercialWithoutPrice['licencia'] = 'COMERCIAL';
        $commercialWithoutPrice['precio'] = 0;

        $badCategory = $this->aplicacionPayload('Categoria rara');
        $badCategory['categoria'] = 'INVENTADA';

        foreach ([$bits, $languages, $freeWithPrice, $commercialWithoutPrice, $badCategory] as $payload) {
            $result = $this->call('POST', '/api/v1/aplicaciones', $payload, $token);

            $this->assertSame(400, $result['status'], $payload['nombre']);
            $this->assertSame('VALIDATION_ERROR', $result['json']['error'], $payload['nombre']);
        }

        $this->assertCount(0, $this->call('GET', '/api/v1/aplicaciones', null, $token)['json']);
    }

    public function testWrongTypesAndMissingFieldsAre400WithDetails(): void
    {
        $payload = $this->aplicacionPayload();
        $payload['numBits'] = '64';
        unset($payload['correo']);

        $result = $this->call('POST', '/api/v1/aplicaciones', $payload, $this->adminToken());

        $this->assertSame(400, $result['status']);
        $this->assertSame('BAD_REQUEST', $result['json']['error']);
        $this->assertContains('numBits must be an integer', $result['json']['details']);
        $this->assertContains('correo is required', $result['json']['details']);
    }

    public function testDuplicateNameIs409IgnoringCase(): void
    {
        $token = $this->adminToken();
        $this->call('POST', '/api/v1/aplicaciones', $this->aplicacionPayload(), $token);

        $duplicate = $this->call('POST', '/api/v1/aplicaciones', $this->aplicacionPayload('visual STUDIO code'), $token);

        $this->assertSame(409, $duplicate['status']);
        $this->assertSame('CONFLICT', $duplicate['json']['error']);
    }

    public function testUpdateOfMissingApplicationIs404AndMalformedIdIs400(): void
    {
        $token = $this->adminToken();

        $this->assertSame(404, $this->call(
            'PUT',
            '/api/v1/aplicaciones/33333333-3333-4333-8333-333333333333',
            $this->aplicacionPayload(),
            $token
        )['status']);
        $this->assertSame(400, $this->call('GET', '/api/v1/aplicaciones/xyz', null, $token)['status']);
    }
}
