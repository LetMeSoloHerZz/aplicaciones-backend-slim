<?php

declare(strict_types=1);

namespace App\Infrastructure\Entrypoints\Rest\V1\Mappers;

use App\Application\Dto\Command\CreateAplicacionCommand;
use App\Application\Dto\Command\UpdateAplicacionCommand;
use App\Application\Dto\Response\AplicacionResponse;
use App\Infrastructure\Entrypoints\Rest\V1\Dto\Request\AplicacionRequest;

final class AplicacionRestMapper
{
    public function toCreateCommand(AplicacionRequest $r): CreateAplicacionCommand
    {
        return new CreateAplicacionCommand(
            $r->nombre,
            $r->proveedor,
            $r->categoria,
            $r->lenguajePrincipal,
            $r->lenguajeSecundario,
            $r->usaBd,
            $r->requiereConexionRed,
            $r->numBits,
            $r->sistemaOperativo,
            $r->requisitosHardware,
            $r->licencia,
            $r->precio,
            $r->descripcion,
            $r->web,
            $r->correo,
            $r->tamanoInstalador,
        );
    }

    public function toUpdateCommand(string $id, AplicacionRequest $r): UpdateAplicacionCommand
    {
        return new UpdateAplicacionCommand(
            $id,
            $r->nombre,
            $r->proveedor,
            $r->categoria,
            $r->lenguajePrincipal,
            $r->lenguajeSecundario,
            $r->usaBd,
            $r->requiereConexionRed,
            $r->numBits,
            $r->sistemaOperativo,
            $r->requisitosHardware,
            $r->licencia,
            $r->precio,
            $r->descripcion,
            $r->web,
            $r->correo,
            $r->tamanoInstalador,
        );
    }

    /** @return array<string, mixed> */
    public function toArray(AplicacionResponse $a): array
    {
        return [
            'id' => $a->id,
            'nombre' => $a->nombre,
            'proveedor' => $a->proveedor,
            'categoria' => $a->categoria,
            'lenguajePrincipal' => $a->lenguajePrincipal,
            'lenguajeSecundario' => $a->lenguajeSecundario,
            'usaBd' => $a->usaBd,
            'requiereConexionRed' => $a->requiereConexionRed,
            'numBits' => $a->numBits,
            'sistemaOperativo' => $a->sistemaOperativo,
            'requisitosHardware' => $a->requisitosHardware,
            'licencia' => $a->licencia,
            'precio' => $a->precio,
            'descripcion' => $a->descripcion,
            'web' => $a->web,
            'correo' => $a->correo,
            'tamanoInstalador' => $a->tamanoInstalador,
        ];
    }

    /**
     * @param list<AplicacionResponse> $apps
     * @return list<array<string, mixed>>
     */
    public function toArrayList(array $apps): array
    {
        return array_map($this->toArray(...), $apps);
    }
}
