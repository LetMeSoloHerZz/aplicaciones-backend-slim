<?php

declare(strict_types=1);

namespace App\Domain\Ports\Out;

use App\Domain\Models\AplicacionModel;

interface UpdateAplicacionPort
{
    public function update(AplicacionModel $aplicacion): AplicacionModel;
}
