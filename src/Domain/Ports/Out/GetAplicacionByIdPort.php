<?php

declare(strict_types=1);

namespace App\Domain\Ports\Out;

use App\Domain\Models\AplicacionModel;
use App\Domain\ValueObjects\AplicacionId;

interface GetAplicacionByIdPort
{
    public function getById(AplicacionId $id): ?AplicacionModel;
}
