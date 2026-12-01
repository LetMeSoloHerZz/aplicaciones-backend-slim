<?php

declare(strict_types=1);

namespace App\Domain\Models;

use App\Domain\Constants\AplicacionLimits;
use App\Domain\Enums\CategoriaAplicacion;
use App\Domain\Enums\Licencia;
use App\Domain\Enums\SistemaOperativo;
use App\Domain\Exceptions\InvalidAplicacionException;
use App\Domain\ValueObjects\AplicacionCorreo;
use App\Domain\ValueObjects\AplicacionId;
use App\Domain\ValueObjects\AplicacionNombre;
use App\Domain\ValueObjects\AplicacionWeb;
use App\Domain\ValueObjects\Precio;
use App\Domain\ValueObjects\TamanoInstalador;

/**
 * Entidad principal del ejercicio 21. Aqui viven TODAS las reglas del caso:
 *  - numBits solo 32 o 64;
 *  - lenguaje secundario distinto del principal (sin distinguir mayusculas);
 *  - licencia GRATUITA u OPEN_SOURCE => precio 0; COMERCIAL => precio > 0.
 */
final readonly class AplicacionModel
{
    public string $proveedor;
    public string $lenguajePrincipal;
    public ?string $lenguajeSecundario;
    public ?string $requisitosHardware;
    public ?string $descripcion;

    public function __construct(
        public AplicacionId $id,
        public AplicacionNombre $nombre,
        string $proveedor,
        public CategoriaAplicacion $categoria,
        string $lenguajePrincipal,
        ?string $lenguajeSecundario,
        public bool $usaBd,
        public bool $requiereConexionRed,
        public int $numBits,
        public SistemaOperativo $sistemaOperativo,
        ?string $requisitosHardware,
        public Licencia $licencia,
        public Precio $precio,
        ?string $descripcion,
        public ?AplicacionWeb $web,
        public AplicacionCorreo $correo,
        public TamanoInstalador $tamanoInstalador,
    ) {
        $this->proveedor = self::requiredText($proveedor, 'proveedor', AplicacionLimits::PROVEEDOR_MAX_LENGTH);
        $this->lenguajePrincipal = self::requiredText(
            $lenguajePrincipal,
            'lenguajePrincipal',
            AplicacionLimits::LENGUAJE_MAX_LENGTH
        );
        $this->lenguajeSecundario = self::optionalText(
            $lenguajeSecundario,
            'lenguajeSecundario',
            AplicacionLimits::LENGUAJE_MAX_LENGTH
        );
        $this->requisitosHardware = self::optionalText(
            $requisitosHardware,
            'requisitosHardware',
            AplicacionLimits::REQUISITOS_MAX_LENGTH
        );
        $this->descripcion = self::optionalText($descripcion, 'descripcion', AplicacionLimits::DESCRIPCION_MAX_LENGTH);

        if (!in_array($numBits, AplicacionLimits::ALLOWED_BITS, true)) {
            throw InvalidAplicacionException::becauseBitsAreInvalid($numBits);
        }

        if (
            $this->lenguajeSecundario !== null
            && mb_strtolower($this->lenguajeSecundario) === mb_strtolower($this->lenguajePrincipal)
        ) {
            throw InvalidAplicacionException::becauseSecondaryLanguageEqualsPrimary($this->lenguajePrincipal);
        }

        if ($licencia->requiresZeroPrice() && !$precio->isZero()) {
            throw InvalidAplicacionException::becauseLicenseRequiresZeroPrice($licencia->value);
        }

        if ($licencia->requiresPositivePrice() && $precio->isZero()) {
            throw InvalidAplicacionException::becauseLicenseRequiresPositivePrice($licencia->value);
        }
    }

    /** Copia con los datos nuevos y el mismo id (inmutabilidad). */
    public function update(
        AplicacionNombre $nombre,
        string $proveedor,
        CategoriaAplicacion $categoria,
        string $lenguajePrincipal,
        ?string $lenguajeSecundario,
        bool $usaBd,
        bool $requiereConexionRed,
        int $numBits,
        SistemaOperativo $sistemaOperativo,
        ?string $requisitosHardware,
        Licencia $licencia,
        Precio $precio,
        ?string $descripcion,
        ?AplicacionWeb $web,
        AplicacionCorreo $correo,
        TamanoInstalador $tamanoInstalador,
    ): self {
        return new self(
            $this->id,
            $nombre,
            $proveedor,
            $categoria,
            $lenguajePrincipal,
            $lenguajeSecundario,
            $usaBd,
            $requiereConexionRed,
            $numBits,
            $sistemaOperativo,
            $requisitosHardware,
            $licencia,
            $precio,
            $descripcion,
            $web,
            $correo,
            $tamanoInstalador,
        );
    }

    public function isFree(): bool
    {
        return $this->precio->isZero();
    }

    private static function requiredText(string $value, string $field, int $max): string
    {
        $value = trim($value);

        if ($value === '') {
            throw InvalidAplicacionException::becauseFieldIsEmpty($field);
        }

        if (mb_strlen($value) > $max) {
            throw InvalidAplicacionException::becauseFieldIsTooLong($field, $max);
        }

        return $value;
    }

    private static function optionalText(?string $value, string $field, int $max): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = trim($value);

        if ($value === '') {
            return null;
        }

        if (mb_strlen($value) > $max) {
            throw InvalidAplicacionException::becauseFieldIsTooLong($field, $max);
        }

        return $value;
    }
}
