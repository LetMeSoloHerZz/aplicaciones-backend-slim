<?php

declare(strict_types=1);

namespace App\Domain\Ports\Out;

use App\Domain\ValueObjects\AplicacionId;

interface DeleteAplicacionPort
{
    public function deleteById(AplicacionId $id): void;
}
