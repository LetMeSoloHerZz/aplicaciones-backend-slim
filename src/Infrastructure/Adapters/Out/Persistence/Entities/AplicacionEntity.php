<?php

declare(strict_types=1);

namespace App\Infrastructure\Adapters\Out\Persistence\Entities;

/** Fila de la tabla aplicaciones tal como se guarda (tipos primitivos). */
final readonly class AplicacionEntity
{
    public function __construct(
        public string $id,
        public string $nombre,
        public string $proveedor,
        public string $categoria,
        public string $lenguajePrincipal,
        public ?string $lenguajeSecundario,
        public int $usaBd,
        public int $requiereConexionRed,
        public int $numBits,
        public string $sistemaOperativo,
        public ?string $requisitosHardware,
        public string $licencia,
        public string $precio,
        public ?string $descripcion,
        public ?string $web,
        public string $correo,
        public string $tamanoInstalador,
    ) {
    }

    /** @param array<string, mixed> $row */
    public static function fromRow(array $row): self
    {
        return new self(
            (string) $row['id'],
            (string) $row['nombre'],
            (string) $row['proveedor'],
            (string) $row['categoria'],
            (string) $row['lenguaje_principal'],
            $row['lenguaje_secundario'] === null ? null : (string) $row['lenguaje_secundario'],
            (int) $row['usa_bd'],
            (int) $row['requiere_conexion_red'],
            (int) $row['num_bits'],
            (string) $row['sistema_operativo'],
            $row['requisitos_hardware'] === null ? null : (string) $row['requisitos_hardware'],
            (string) $row['licencia'],
            (string) $row['precio'],
            $row['descripcion'] === null ? null : (string) $row['descripcion'],
            $row['web'] === null ? null : (string) $row['web'],
            (string) $row['correo'],
            (string) $row['tamano_instalador'],
        );
    }

    /** @return array<string, string|int|null> */
    public function toParams(): array
    {
        return [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'proveedor' => $this->proveedor,
            'categoria' => $this->categoria,
            'lenguaje_principal' => $this->lenguajePrincipal,
            'lenguaje_secundario' => $this->lenguajeSecundario,
            'usa_bd' => $this->usaBd,
            'requiere_conexion_red' => $this->requiereConexionRed,
            'num_bits' => $this->numBits,
            'sistema_operativo' => $this->sistemaOperativo,
            'requisitos_hardware' => $this->requisitosHardware,
            'licencia' => $this->licencia,
            'precio' => $this->precio,
            'descripcion' => $this->descripcion,
            'web' => $this->web,
            'correo' => $this->correo,
            'tamano_instalador' => $this->tamanoInstalador,
        ];
    }
}
