<?php

declare(strict_types=1);

namespace App\Infrastructure\Adapters\Out\Persistence\Repositories;

use App\Domain\Exceptions\AplicacionAlreadyExistsException;
use App\Domain\Models\AplicacionModel;
use App\Domain\Ports\Out\DeleteAplicacionPort;
use App\Domain\Ports\Out\GetAllAplicacionesPort;
use App\Domain\Ports\Out\GetAplicacionByIdPort;
use App\Domain\Ports\Out\GetAplicacionByNombrePort;
use App\Domain\Ports\Out\SaveAplicacionPort;
use App\Domain\Ports\Out\UpdateAplicacionPort;
use App\Domain\ValueObjects\AplicacionId;
use App\Domain\ValueObjects\AplicacionNombre;
use App\Infrastructure\Adapters\Out\Persistence\Entities\AplicacionEntity;
use App\Infrastructure\Adapters\Out\Persistence\Mappers\AplicacionPersistenceMapper;
use PDO;
use PDOException;

final class PdoAplicacionRepository implements
    SaveAplicacionPort,
    UpdateAplicacionPort,
    DeleteAplicacionPort,
    GetAplicacionByIdPort,
    GetAplicacionByNombrePort,
    GetAllAplicacionesPort
{
    private const COLUMNS = 'id, nombre, proveedor, categoria, lenguaje_principal, lenguaje_secundario, '
        . 'usa_bd, requiere_conexion_red, num_bits, sistema_operativo, requisitos_hardware, licencia, '
        . 'precio, descripcion, web, correo, tamano_instalador';

    public function __construct(
        private readonly PDO $pdo,
        private readonly AplicacionPersistenceMapper $mapper,
    ) {
    }

    public function save(AplicacionModel $aplicacion): AplicacionModel
    {
        $entity = $this->mapper->toEntity($aplicacion);

        $statement = $this->pdo->prepare(
            'INSERT INTO aplicaciones (' . self::COLUMNS . ') VALUES ('
            . ':id, :nombre, :proveedor, :categoria, :lenguaje_principal, :lenguaje_secundario, '
            . ':usa_bd, :requiere_conexion_red, :num_bits, :sistema_operativo, :requisitos_hardware, :licencia, '
            . ':precio, :descripcion, :web, :correo, :tamano_instalador)'
        );

        try {
            $statement->execute($entity->toParams());
        } catch (PDOException $e) {
            throw $this->translate($e, $entity);
        }

        return $aplicacion;
    }

    public function update(AplicacionModel $aplicacion): AplicacionModel
    {
        $entity = $this->mapper->toEntity($aplicacion);

        $statement = $this->pdo->prepare(
            'UPDATE aplicaciones SET nombre = :nombre, proveedor = :proveedor, categoria = :categoria, '
            . 'lenguaje_principal = :lenguaje_principal, lenguaje_secundario = :lenguaje_secundario, '
            . 'usa_bd = :usa_bd, requiere_conexion_red = :requiere_conexion_red, num_bits = :num_bits, '
            . 'sistema_operativo = :sistema_operativo, requisitos_hardware = :requisitos_hardware, '
            . 'licencia = :licencia, precio = :precio, descripcion = :descripcion, web = :web, '
            . 'correo = :correo, tamano_instalador = :tamano_instalador WHERE id = :id'
        );

        try {
            $statement->execute($entity->toParams());
        } catch (PDOException $e) {
            throw $this->translate($e, $entity);
        }

        return $aplicacion;
    }

    public function deleteById(AplicacionId $id): void
    {
        $statement = $this->pdo->prepare('DELETE FROM aplicaciones WHERE id = :id');
        $statement->execute(['id' => $id->value()]);
    }

    public function getById(AplicacionId $id): ?AplicacionModel
    {
        $statement = $this->pdo->prepare('SELECT ' . self::COLUMNS . ' FROM aplicaciones WHERE id = :id');
        $statement->execute(['id' => $id->value()]);

        return $this->hydrateOne($statement->fetch());
    }

    public function getByNombre(AplicacionNombre $nombre): ?AplicacionModel
    {
        // LOWER() hace la busqueda insensible a mayusculas tambien en SQLite.
        $statement = $this->pdo->prepare(
            'SELECT ' . self::COLUMNS . ' FROM aplicaciones WHERE LOWER(nombre) = LOWER(:nombre)'
        );
        $statement->execute(['nombre' => $nombre->value()]);

        return $this->hydrateOne($statement->fetch());
    }

    public function getAll(): array
    {
        $rows = $this->pdo
            ->query('SELECT ' . self::COLUMNS . ' FROM aplicaciones ORDER BY nombre')
            ->fetchAll();

        return array_map(
            fn (array $row): AplicacionModel => $this->mapper->toModel(AplicacionEntity::fromRow($row)),
            $rows,
        );
    }

    private function hydrateOne(mixed $row): ?AplicacionModel
    {
        if (!is_array($row)) {
            return null;
        }

        return $this->mapper->toModel(AplicacionEntity::fromRow($row));
    }

    private function translate(PDOException $e, AplicacionEntity $entity): \Throwable
    {
        if ((string) $e->getCode() === '23000') {
            return AplicacionAlreadyExistsException::becauseNombreAlreadyExists($entity->nombre);
        }

        return $e;
    }
}
