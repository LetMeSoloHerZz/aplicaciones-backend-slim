<?php

declare(strict_types=1);

namespace App\Application\Dto\Command;

final readonly class DeleteAplicacionCommand
{
    public function __construct(public string $id)
    {
    }
}
