<?php

declare(strict_types=1);

namespace App\Domain\Ports\Out;

use App\Domain\Models\AplicacionModel;

interface GetAllAplicacionesPort
{
    /** @return list<AplicacionModel> */
    public function getAll(): array;
}
