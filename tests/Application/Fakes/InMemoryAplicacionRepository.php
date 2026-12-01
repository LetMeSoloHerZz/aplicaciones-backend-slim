<?php

declare(strict_types=1);

namespace Tests\Application\Fakes;

use App\Domain\Models\AplicacionModel;
use App\Domain\Ports\Out\DeleteAplicacionPort;
use App\Domain\Ports\Out\GetAllAplicacionesPort;
use App\Domain\Ports\Out\GetAplicacionByIdPort;
use App\Domain\Ports\Out\GetAplicacionByNombrePort;
use App\Domain\Ports\Out\SaveAplicacionPort;
use App\Domain\Ports\Out\UpdateAplicacionPort;
use App\Domain\ValueObjects\AplicacionId;
use App\Domain\ValueObjects\AplicacionNombre;

final class InMemoryAplicacionRepository implements
    SaveAplicacionPort,
    UpdateAplicacionPort,
    DeleteAplicacionPort,
    GetAplicacionByIdPort,
    GetAplicacionByNombrePort,
    GetAllAplicacionesPort
{
    /** @var array<string, AplicacionModel> */
    private array $items = [];

    public function save(AplicacionModel $aplicacion): AplicacionModel
    {
        $this->items[$aplicacion->id->value()] = $aplicacion;

        return $aplicacion;
    }

    public function update(AplicacionModel $aplicacion): AplicacionModel
    {
        $this->items[$aplicacion->id->value()] = $aplicacion;

        return $aplicacion;
    }

    public function deleteById(AplicacionId $id): void
    {
        unset($this->items[$id->value()]);
    }

    public function getById(AplicacionId $id): ?AplicacionModel
    {
        return $this->items[$id->value()] ?? null;
    }

    public function getByNombre(AplicacionNombre $nombre): ?AplicacionModel
    {
        foreach ($this->items as $item) {
            if (mb_strtolower($item->nombre->value()) === mb_strtolower($nombre->value())) {
                return $item;
            }
        }

        return null;
    }

    public function getAll(): array
    {
        return array_values($this->items);
    }
}
