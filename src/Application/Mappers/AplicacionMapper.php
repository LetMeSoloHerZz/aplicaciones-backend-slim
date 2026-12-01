<?php

declare(strict_types=1);

namespace App\Application\Mappers;

use App\Application\Dto\Command\CreateAplicacionCommand;
use App\Application\Dto\Command\UpdateAplicacionCommand;
use App\Application\Dto\Response\AplicacionResponse;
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

final class AplicacionMapper
{
    /**
     * Convierte primitivos en value objects y construye el modelo. El constructor
     * del modelo es quien aplica las reglas del caso (bits, lenguajes, precio/licencia).
     */
    public function toModel(AplicacionId $id, CreateAplicacionCommand|UpdateAplicacionCommand $command): AplicacionModel
    {
        return new AplicacionModel(
            $id,
            AplicacionNombre::fromString($command->nombre),
            $command->proveedor,
            CategoriaAplicacion::fromInput($command->categoria),
            $command->lenguajePrincipal,
            $command->lenguajeSecundario,
            $command->usaBd,
            $command->requiereConexionRed,
            $command->numBits,
            SistemaOperativo::fromInput($command->sistemaOperativo),
            $command->requisitosHardware,
            Licencia::fromInput($command->licencia),
            Precio::fromNumeric($command->precio),
            $command->descripcion,
            AplicacionWeb::fromNullable($command->web),
            AplicacionCorreo::fromString($command->correo),
            TamanoInstalador::fromNumeric($command->tamanoInstalador),
        );
    }

    public function toResponse(AplicacionModel $app): AplicacionResponse
    {
        return new AplicacionResponse(
            $app->id->value(),
            $app->nombre->value(),
            $app->proveedor,
            $app->categoria->value,
            $app->lenguajePrincipal,
            $app->lenguajeSecundario,
            $app->usaBd,
            $app->requiereConexionRed,
            $app->numBits,
            $app->sistemaOperativo->value,
            $app->requisitosHardware,
            $app->licencia->value,
            $app->precio->value(),
            $app->descripcion,
            $app->web?->value(),
            $app->correo->value(),
            $app->tamanoInstalador->value(),
        );
    }

    /**
     * @param list<AplicacionModel> $apps
     * @return list<AplicacionResponse>
     */
    public function toResponseList(array $apps): array
    {
        return array_values(array_map($this->toResponse(...), $apps));
    }
}
