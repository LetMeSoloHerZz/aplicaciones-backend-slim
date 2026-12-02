#!/bin/sh
# Si RUN_MIGRATIONS=true crea las tablas (idempotente) antes de arrancar Apache.
set -e

if [ "${RUN_MIGRATIONS:-false}" = "true" ]; then
    php /var/www/html/bin/migrate.php || echo "ADVERTENCIA: la migracion fallo; la API respondera 503 hasta que la base este disponible."
fi

exec docker-php-entrypoint apache2-foreground
