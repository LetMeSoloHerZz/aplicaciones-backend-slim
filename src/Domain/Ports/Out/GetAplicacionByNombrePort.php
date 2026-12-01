<?php

declare(strict_types=1);

namespace App\Domain\Ports\Out;

use App\Domain\Models\AplicacionModel;
use App\Domain\ValueObjects\AplicacionNombre;

interface GetAplicacionByNombrePort
{
    public function getByNombre(AplicacionNombre $nombre): ?AplicacionModel;
}
