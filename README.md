# Aplicaciones Backend (Slim 4, PHP)

Backend REST para la entidad **Aplicacion** (Ejercicio 21) con **arquitectura hexagonal**,
autenticación **JWT**, roles (`ADMIN` y `USER`) y persistencia en MySQL / TiDB Cloud.

> Proyecto de la **Unidad 4 — Examen final** de Desarrollo Web (Universidad de Cartagena, Ingeniería de Software).
> Framework elegido: **Slim 4** (PHP 8.3).

El README se completa en las fases siguientes (API, despliegue, pruebas y CI/CD).

## Requisitos

- PHP 8.2 o superior (o Docker) y Composer.

## Pruebas (con Docker, sin instalar PHP)

```bash
docker run --rm -v "$PWD:/app" -w /app composer:2 install --no-interaction
docker run --rm -v "$PWD:/app" -w /app php:8.3-cli vendor/bin/phpunit
```
