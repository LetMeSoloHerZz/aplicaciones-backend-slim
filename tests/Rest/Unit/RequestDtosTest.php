<?php

declare(strict_types=1);

namespace Tests\Rest\Unit;

use App\Infrastructure\Entrypoints\Rest\V1\Dto\Request\AplicacionRequest;
use App\Infrastructure\Entrypoints\Rest\V1\Dto\Request\CreateUserRequest;
use App\Infrastructure\Entrypoints\Rest\V1\Dto\Request\LoginRequest;
use App\Infrastructure\Entrypoints\Rest\V1\Dto\Request\UpdateUserRequest;
use App\Infrastructure\Entrypoints\Rest\V1\Errors\InvalidRequestException;
use PHPUnit\Framework\TestCase;

final class RequestDtosTest extends TestCase
{
    /** @return array<string, mixed> */
    private function validAplicacion(): array
    {
        return [
            'nombre' => 'Visual Studio Code',
            'proveedor' => 'Microsoft',
            'categoria' => 'DESARROLLO',
            'lenguajePrincipal' => 'TypeScript',
            'lenguajeSecundario' => 'JavaScript',
            'usaBd' => false,
            'requiereConexionRed' => false,
            'numBits' => 64,
            'sistemaOperativo' => 'MULTIPLATAFORMA',
            'requisitosHardware' => '4 GB de RAM',
            'licencia' => 'OPEN_SOURCE',
            'precio' => 0,
            'descripcion' => 'Editor.',
            'web' => 'https://code.visualstudio.com',
            'correo' => 'soporte@ejemplo.com',
            'tamanoInstalador' => 95.5,
        ];
    }

    public function testLoginRequestReadsFields(): void
    {
        $dto = LoginRequest::fromBody(['email' => 'a@b.com', 'password' => 'x']);

        $this->assertSame('a@b.com', $dto->email);
        $this->assertSame('x', $dto->password);
    }

    public function testBodyThatIsNotAnObjectIsRejected(): void
    {
        foreach ([null, 'texto', 5, ['a', 'b']] as $body) {
            try {
                LoginRequest::fromBody($body);
                $this->fail('Deberia rechazar el cuerpo');
            } catch (InvalidRequestException $e) {
                $this->assertSame('The request body must be a JSON object.', $e->getMessage());
            }
        }
    }

    public function testMissingFieldsAreAllReportedTogether(): void
    {
        try {
            CreateUserRequest::fromBody(['name' => 'Ana Perez']);
            $this->fail('Deberia rechazar');
        } catch (InvalidRequestException $e) {
            $this->assertContains('email is required', $e->errors());
            $this->assertContains('password is required', $e->errors());
        }
    }

    public function testCreateUserDefaultsRoleAndStatus(): void
    {
        $dto = CreateUserRequest::fromBody(['name' => 'Ana', 'email' => 'a@b.com', 'password' => 'Secreta123']);

        $this->assertSame('USER', $dto->role);
        $this->assertSame('ACTIVE', $dto->status);
    }

    public function testUpdateUserPasswordIsOptional(): void
    {
        $dto = UpdateUserRequest::fromBody([
            'name' => 'Ana', 'email' => 'a@b.com', 'role' => 'USER', 'status' => 'ACTIVE',
        ]);

        $this->assertNull($dto->password);
    }

    public function testWrongTypesAreRejectedWithoutCoercion(): void
    {
        $body = $this->validAplicacion();
        $body['numBits'] = '64';
        $body['usaBd'] = 'false';
        $body['nombre'] = 123;

        try {
            AplicacionRequest::fromBody($body);
            $this->fail('Deberia rechazar');
        } catch (InvalidRequestException $e) {
            $this->assertContains('numBits must be an integer', $e->errors());
            $this->assertContains('usaBd must be true or false', $e->errors());
            $this->assertContains('nombre must be a string', $e->errors());
        }
    }

    public function testValidAplicacionIsAccepted(): void
    {
        $dto = AplicacionRequest::fromBody($this->validAplicacion());

        $this->assertSame('Visual Studio Code', $dto->nombre);
        $this->assertSame(64, $dto->numBits);
        $this->assertSame(95.5, $dto->tamanoInstalador);
        $this->assertSame('JavaScript', $dto->lenguajeSecundario);
    }

    public function testOptionalFieldsMayBeOmittedOrNull(): void
    {
        $body = $this->validAplicacion();
        unset($body['lenguajeSecundario'], $body['web']);
        $body['descripcion'] = null;

        $dto = AplicacionRequest::fromBody($body);

        $this->assertNull($dto->lenguajeSecundario);
        $this->assertNull($dto->web);
        $this->assertNull($dto->descripcion);
    }

    public function testPriceAcceptsNumbersAndNumericStringsButNotBooleans(): void
    {
        $body = $this->validAplicacion();
        $body['precio'] = '12.50';
        $this->assertSame('12.50', AplicacionRequest::fromBody($body)->precio);

        $body['precio'] = true;
        $this->expectException(InvalidRequestException::class);
        AplicacionRequest::fromBody($body);
    }
}
