<?php

declare(strict_types=1);

namespace App\Infrastructure\Entrypoints\Rest\V1\Dto\Request;

/** Cuerpo de POST y PUT /aplicaciones (en PUT se reemplaza el recurso completo). */
final readonly class AplicacionRequest
{
    public function __construct(
        public string $nombre,
        public string $proveedor,
        public string $categoria,
        public string $lenguajePrincipal,
        public ?string $lenguajeSecundario,
        public bool $usaBd,
        public bool $requiereConexionRed,
        public int $numBits,
        public string $sistemaOperativo,
        public ?string $requisitosHardware,
        public string $licencia,
        public int|float|string $precio,
        public ?string $descripcion,
        public ?string $web,
        public string $correo,
        public int|float|string $tamanoInstalador,
    ) {
    }

    public static function fromBody(mixed $body): self
    {
        $reader = BodyReader::from($body);

        $request = new self(
            $reader->string('nombre'),
            $reader->string('proveedor'),
            $reader->string('categoria'),
            $reader->string('lenguajePrincipal'),
            $reader->optionalString('lenguajeSecundario'),
            $reader->bool('usaBd'),
            $reader->bool('requiereConexionRed'),
            $reader->int('numBits'),
            $reader->string('sistemaOperativo'),
            $reader->optionalString('requisitosHardware'),
            $reader->string('licencia'),
            $reader->number('precio'),
            $reader->optionalString('descripcion'),
            $reader->optionalString('web'),
            $reader->string('correo'),
            $reader->number('tamanoInstalador'),
        );
        $reader->assertValid();

        return $request;
    }
}
