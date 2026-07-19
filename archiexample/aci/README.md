# ACI Symfony Backend

Symfony implementation of the ACI bounded context.

## Source Of Truth

- Domain and operation docs: `functiondocs/docs/aci`
- Layering rules: `structurizr/diagram/class_types_aci.yaml`
- Docker/shared-kernel reference: `structurizr/reference/theseus-backend`

The implementation follows the operation docs when they differ from entity docs. In particular, `Actor.type` is implemented with `person`, `organization`, and `system`.

## Local Setup

This workspace may not have host PHP. Run PHP and Composer through Docker.

```bash
docker compose up -d --build
docker compose exec php composer install
docker compose exec php php bin/console doctrine:migrations:migrate --no-interaction
```

The app is served through nginx at `http://localhost:8080` by default. Override with `APP_PORT`.

Services:

- `php`: PHP 8.3 FPM Symfony runtime
- `nginx`: public HTTP entrypoint rooted at `public/`
- `mysql`: ACI database
- `redis`: available for future cache/message work
- `mailpit`: available for future email work

## Verification

Use Docker-only commands:

```bash
docker run --rm -u "$(id -u):$(id -g)" -v "$PWD":/app -w /app composer:2 validate
docker run --rm -u "$(id -u):$(id -g)" -v "$PWD":/app -w /app composer:2 dump-autoload
docker compose exec php php bin/console lint:container
docker compose exec php php bin/console debug:router
docker compose exec php php bin/console doctrine:migrations:migrate --no-interaction
docker compose exec php php bin/console doctrine:schema:validate
```

## API Routes

All routes are under `/api/v1/aci`.

Items:

- `POST /items`
- `PATCH /items/{uuid}`
- `PATCH /items/{uuid}/status`
- `DELETE /items/{uuid}`

Collections:

- `POST /collections`
- `PATCH /collections/{uuid}`
- `POST /collections/{uuid}/items`
- `DELETE /collections/{uuid}/items/{itemUuid}`
- `DELETE /collections/{uuid}`

Actors:

- `POST /actors`
- `PATCH /actors/{uuid}`
- `PATCH /actors/{uuid}/roles`
- `PUT /actors/{uuid}/items/{itemUuid}/role`
- `DELETE /actors/{uuid}/items/{itemUuid}/role`
- `DELETE /actors/{uuid}`

Error mapping:

- `404`: missing entity
- `409`: version mismatch or guarded delete/reference conflict
- `422`: invalid JSON body, missing field, invalid enum, duplicate role/member

## Architecture

The active ACI code is split by namespace:

- `Src\Aci\Domain`: aggregates, value objects, events, repository interfaces, use cases
- `Src\Aci\Application`: commands, handlers, response DTOs
- `Src\Aci\Infrastructure`: Symfony HTTP controllers and Doctrine DBAL repositories

`src/Shared` and `src/Core` were copied from Theseus for traceability. Symfony service discovery only registers the framework-neutral Shared Domain/Application classes and the Symfony bus replacement, not the copied Laravel/Illuminate infrastructure.
