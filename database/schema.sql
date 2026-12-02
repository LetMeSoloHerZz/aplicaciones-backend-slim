-- Esquema portable (MySQL / TiDB Cloud y SQLite para las pruebas).
-- Es idempotente: se puede ejecutar varias veces.

CREATE TABLE IF NOT EXISTS users (
    id CHAR(36) NOT NULL PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL,
    status VARCHAR(20) NOT NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    CONSTRAINT uq_users_email UNIQUE (email)
);

CREATE TABLE IF NOT EXISTS aplicaciones (
    id CHAR(36) NOT NULL PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    proveedor VARCHAR(100) NOT NULL,
    categoria VARCHAR(30) NOT NULL,
    lenguaje_principal VARCHAR(50) NOT NULL,
    lenguaje_secundario VARCHAR(50) NULL,
    usa_bd TINYINT NOT NULL,
    requiere_conexion_red TINYINT NOT NULL,
    num_bits INT NOT NULL,
    sistema_operativo VARCHAR(30) NOT NULL,
    requisitos_hardware VARCHAR(500) NULL,
    licencia VARCHAR(30) NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    descripcion TEXT NULL,
    web VARCHAR(255) NULL,
    correo VARCHAR(150) NOT NULL,
    tamano_instalador DECIMAL(10,2) NOT NULL,
    CONSTRAINT uq_aplicaciones_nombre UNIQUE (nombre),
    CONSTRAINT ck_aplicaciones_bits CHECK (num_bits IN (32, 64))
);
