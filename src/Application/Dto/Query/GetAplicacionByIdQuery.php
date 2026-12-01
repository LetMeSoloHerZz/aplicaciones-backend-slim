<?php

declare(strict_types=1);

namespace App\Application\Dto\Query;

final readonly class GetAplicacionByIdQuery
{
    public function __construct(public string $id)
    {
    }
}
