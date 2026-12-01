<?php

declare(strict_types=1);

namespace App\Application\Dto\Command;

final readonly class UpdateAplicacionCommand
{
    public function __construct(
        public string $id,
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
}
