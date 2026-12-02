# Aplicaciones Backend (Slim 4, PHP)

Backend REST de la entidad **Aplicación** (Ejercicio 21) con **arquitectura hexagonal**,
autenticación **JWT**, permisos por rol (`ADMIN` / `USER`), gestión de usuarios y persistencia en
MySQL / TiDB Cloud. Proyecto de la **Unidad 4 — Examen final** de Desarrollo Web
(Universidad de Cartagena, Ingeniería de Software). Framework: **Slim 4** sobre PHP 8.3.

- Documentación interactiva (Swagger UI): `/docs` — especificación OpenAPI: `/openapi.yaml`
- Colección de Postman: [`postman/Ejercicio21-Aplicaciones-Slim.postman_collection.json`](postman/Ejercicio21-Aplicaciones-Slim.postman_collection.json)

> Las credenciales del administrador de prueba **no** están en este repositorio, ni en el video ni en
> esta documentación: se entregan únicamente en el PDF cargado en Moodle.

## Arquitectura

```
src/
├── Domain/                    # Núcleo: no depende de ningún framework
│   ├── Constants/             # límites de campos
│   ├── Enums/                 # UserRole, UserStatus, CategoriaAplicacion, SistemaOperativo, Licencia
│   ├── Exceptions/            # excepciones de dominio y de seguridad
│   ├── ValueObjects/          # UserEmail, PlainPassword, Precio, AplicacionNombre, ...
│   ├── Models/                # UserModel, AplicacionModel (aquí viven las reglas del caso)
│   └── Ports/Out/             # puertos de salida: Save/Update/Delete/Get..., PasswordHasher, TokenIssuer/Verifier
├── Application/               # Casos de uso
│   ├── Dto/{Command,Query,Response}/
│   ├── Mappers/
│   ├── Ports/In/              # puertos de entrada: XUseCase
│   └── Services/              # implementaciones: XService
├── Infrastructure/
│   ├── Adapters/Out/
│   │   ├── Persistence/       # PDO: entidades, mappers, repositorios, conexión, esquema
│   │   └── Security/          # BcryptPasswordHasher, JwtTokenService (emite y valida JWT)
│   ├── Entrypoints/Rest/V1/   # Slim: controladores, DTOs request, mappers, middleware, errores, rutas
│   └── Config/                # raíz de composición (Services, ApplicationFactory, AdminSeeder)
└── Common/                    # Env, Uuid
```

Flujo de una operación: `Controller → UseCase (puerto de entrada) → Service → puerto de salida → adaptador PDO`.

| Qué | Dónde |
|---|---|
| Validación del JWT (firma, expiración, emisor) | `Infrastructure/Adapters/Out/Security/JwtTokenService::verify`, invocado por `JwtAuthMiddleware` |
| Permisos por rol | `Infrastructure/Entrypoints/Rest/V1/Middleware/RequireRoleMiddleware`, aplicado en `Routing/Routes.php` |
| Reglas del caso (bits, lenguajes, licencia/precio) | `Domain/Models/AplicacionModel` |
| Unicidad (correo, nombre) | servicios de aplicación + restricción `UNIQUE` en `database/schema.sql` |

## Autenticación y permisos

1. `POST /api/v1/auth/login` con `{"email": "...", "password": "..."}` devuelve `accessToken` (JWT HS256, 15 min por defecto).
2. En cada petición protegida se envía la cabecera:

```
Authorization: Bearer <accessToken>
```

En Swagger UI: botón **Authorize** → pegar solo el token.

| Rol | Puede |
|---|---|
| Cualquier usuario autenticado | `GET /auth/me`, `GET /aplicaciones`, `GET /aplicaciones/{id}` |
| `ADMIN` | todo lo anterior + `/users` (CRUD) + `POST`/`PUT`/`DELETE` de `/aplicaciones` |

Sin token o con token inválido/vencido → **401**. Con token válido pero sin permiso → **403**.
Las claves se guardan con **bcrypt** y nunca se devuelven en ninguna respuesta. El middleware JWT además
comprueba que el usuario siga existiendo y activo, y usa su rol actual de la base de datos.

## Endpoints (`/api/v1`)

| Método | Ruta | Acceso |
|---|---|---|
| POST | `/auth/login` | público |
| GET | `/auth/me` | autenticado |
| GET / POST | `/users` | ADMIN |
| GET / PUT / DELETE | `/users/{id}` | ADMIN |
| GET | `/aplicaciones`, `/aplicaciones/{id}` | autenticado |
| POST | `/aplicaciones` | ADMIN |
| PUT / DELETE | `/aplicaciones/{id}` | ADMIN |

Además: `GET /health`, `GET /docs`, `GET /openapi.yaml`. Errores en JSON uniforme:
`{"status","error","message","path","timestamp","details?"}`.

### Reglas de la entidad Aplicación

- `numBits` solo 32 o 64.
- `lenguajeSecundario` distinto de `lenguajePrincipal` (sin distinguir mayúsculas).
- Licencia `GRATUITA` u `OPEN_SOURCE` ⇒ precio 0; `COMERCIAL` ⇒ precio > 0.
- `nombre` único.

## Ejecutar en local

Con Docker (API + MySQL):

```bash
docker compose up --build
# API http://localhost:8080  ·  Swagger http://localhost:8080/docs
docker compose exec -e ADMIN_EMAIL=admin@local.test -e ADMIN_PASSWORD=Admin12345 app php bin/create-admin.php
```

## Pruebas

```bash
docker run --rm -v "$PWD:/app" -w /app composer:2 install --no-interaction
docker run --rm -v "$PWD:/app" -w /app php:8.3-cli vendor/bin/phpunit
```

Incluye pruebas unitarias del dominio y la aplicación, de persistencia (SQLite en memoria con el mismo
`database/schema.sql`), de seguridad (bcrypt y JWT) y pruebas HTTP en proceso de toda la API.

## Colección de Postman

Importe `postman/Ejercicio21-Aplicaciones-Slim.postman_collection.json`.

- **URL:** variable de colección `baseUrl` (por defecto el backend desplegado; local: `http://localhost:8080`).
- **Token:** la petición *0.4 Login como ADMIN* lo guarda en `token` y toda la colección lo envía como `Bearer`.
- **Credenciales:** completar `adminEmail` y `adminPassword` (Current value) con las del PDF de Moodle.
- Ejecutar con *Collection Runner* en orden (carpetas 0 → 4). Incluye login, usuarios, permisos por rol (una operación permitida y una rechazada) y CRUD de la entidad.

## Despliegue

- **Base de datos:** TiDB Cloud (MySQL compatible). Crear una vez la base con `database/create-database.sql`;
  las tablas las crea la aplicación al arrancar (`RUN_MIGRATIONS=true`) o con `php bin/migrate.php`.
- **Servicio web:** Render, imagen Docker (`Dockerfile`, blueprint `render.yaml`). Variables: `DB_HOST`, `DB_PORT`,
  `DB_NAME`, `DB_USERNAME`, `DB_PASSWORD`, `DB_SSL_MODE=REQUIRED`, `JWT_SECRET` (generado por Render), `JWT_EXPIRATION_SECONDS`, `JWT_ISSUER`.
- **CI/CD:** GitHub Actions. `CI` ejecuta PHPUnit, la colección de Postman con Newman contra MySQL y construye la imagen.
  `Deploy` dispara el *Deploy Hook* de Render (secreto `RENDER_DEPLOY_HOOK_URL`) solo si `CI` termina bien en `main`.
- **Administrador:** se crea una vez con `php bin/create-admin.php` (variables `ADMIN_EMAIL` / `ADMIN_PASSWORD`), sin guardar la clave en el repositorio.
