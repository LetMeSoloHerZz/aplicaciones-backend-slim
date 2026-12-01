<?php

declare(strict_types=1);

namespace App\Domain\Ports\Out;

use App\Domain\Models\AplicacionModel;

interface SaveAplicacionPort
{
    public function save(AplicacionModel $aplicacion): AplicacionModel;
}
