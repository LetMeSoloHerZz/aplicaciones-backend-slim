<?php

declare(strict_types=1);

namespace App\Domain\Constants;

final class AplicacionLimits
{
    public const NOMBRE_MIN_LENGTH = 2;
    public const NOMBRE_MAX_LENGTH = 100;
    public const PROVEEDOR_MAX_LENGTH = 100;
    public const LENGUAJE_MAX_LENGTH = 50;
    public const REQUISITOS_MAX_LENGTH = 500;
    public const DESCRIPCION_MAX_LENGTH = 1000;
    public const WEB_MAX_LENGTH = 255;
    public const CORREO_MAX_LENGTH = 120;
    public const PRECIO_MAX = 99999999.99;
    public const ALLOWED_BITS = [32, 64];

    private function __construct()
    {
    }
}
