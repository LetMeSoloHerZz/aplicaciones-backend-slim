<?php

declare(strict_types=1);

namespace Tests\Rest;

final class SystemApiTest extends ApiTestCase
{
    public function testHealthIsPublic(): void
    {
        $result = $this->call('GET', '/health');

        $this->assertSame(200, $result['status']);
        $this->assertSame('UP', $result['json']['status']);
    }

    public function testRootListsDocumentationLinks(): void
    {
        $result = $this->call('GET', '/');

        $this->assertSame(200, $result['status']);
        $this->assertSame('/docs', $result['json']['documentation']);
    }

    public function testSwaggerUiAndOpenApiAreServed(): void
    {
        $docs = $this->call('GET', '/docs');
        $spec = $this->call('GET', '/openapi.yaml');

        $this->assertSame(200, $docs['status']);
        $this->assertStringContainsString('SwaggerUIBundle', $docs['raw']);
        $this->assertSame(200, $spec['status']);
        $this->assertStringContainsString('openapi: 3.0.3', $spec['raw']);
        $this->assertStringContainsString('bearerAuth', $spec['raw']);
    }

    public function testUnknownRouteReturnsJson404(): void
    {
        $result = $this->call('GET', '/no-existe');

        $this->assertSame(404, $result['status']);
        $this->assertSame('NOT_FOUND', $result['json']['error']);
        $this->assertSame('/no-existe', $result['json']['path']);
    }

    public function testWrongMethodReturnsJson405WithAllowHeader(): void
    {
        $result = $this->call('PUT', '/health', []);

        $this->assertSame(405, $result['status']);
        $this->assertSame('METHOD_NOT_ALLOWED', $result['json']['error']);
        $this->assertStringContainsString('GET', $result['headers']['Allow'][0]);
    }
}
