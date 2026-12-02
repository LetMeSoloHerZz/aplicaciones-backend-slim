-- Ejecutar una sola vez en TiDB Cloud (SQL Editor) o en MySQL antes del primer despliegue.
-- Las tablas las crea solas la aplicacion al arrancar (RUN_MIGRATIONS=true) o `php bin/migrate.php`.
CREATE DATABASE IF NOT EXISTS aplicaciones_slim CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
