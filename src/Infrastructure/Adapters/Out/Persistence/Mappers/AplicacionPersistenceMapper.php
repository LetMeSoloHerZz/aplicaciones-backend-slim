<?php

declare(strict_types=1);

namespace App\Infrastructure\Adapters\Out\Persistence\Mappers;

use App\Domain\Enums\CategoriaAplicacion;
use App\Domain\Enums\Licencia;
use App\Domain\Enums\SistemaOperativo;
use App\Domain\Models\AplicacionModel;
use App\Domain\ValueObjects\AplicacionCorreo;
use App\Domain\ValueObjects\AplicacionId;
use App\Domain\ValueObjects\AplicacionNombre;
use App\Domain\ValueObjects\AplicacionWeb;
use App\Domain\ValueObjects\Precio;
use App\Domain\ValueObjects\TamanoInstalador;
use App\Infrastructure\Adapters\Out\Persistence\Entities\AplicacionEntity;

final class AplicacionPersistenceMapper
{
    public function toEntity(AplicacionModel $app): AplicacionEntity
    {
        return new AplicacionEntity(
            $app->id->value(),
            $app->nombre->value(),
            $app->proveedor,
            $app->categoria->value,
            $app->lenguajePrincipal,
            $app->lenguajeSecundario,
            $app->usaBd ? 1 : 0,
            $app->requiereConexionRed ? 1 : 0,
            $app->numBits,
            $app->sistemaOperativo->value,
            $app->requisitosHardware,
            $app->licencia->value,
            number_format($app->precio->value(), 2, '.', ''),
            $app->descripcion,
            $app->web?->value(),
            $app->correo->value(),
            number_format($app->tamanoInstalador->value(), 2, '.', ''),
        );
    }

    public function toModel(AplicacionEntity $entity): AplicacionModel
    {
        return new AplicacionModel(
            AplicacionId::fromString($entity->id),
            AplicacionNombre::fromString($entity->nombre),
            $entity->proveedor,
            CategoriaAplicacion::fromInput($entity->categoria),
            $entity->lenguajePrincipal,
            $entity->lenguajeSecundario,
            $entity->usaBd === 1,
            $entity->requiereConexionRed === 1,
            $entity->numBits,
            SistemaOperativo::fromInput($entity->sistemaOperativo),
            $entity->requisitosHardware,
            Licencia::fromInput($entity->licencia),
            Precio::fromNumeric($entity->precio),
            $entity->descripcion,
            AplicacionWeb::fromNullable($entity->web),
            AplicacionCorreo::fromString($entity->correo),
            TamanoInstalador::fromNumeric($entity->tamanoInstalador),
        );
    }
}
