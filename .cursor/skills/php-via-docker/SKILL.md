---
name: php-via-docker
description: Runs PHP, Composer, and Symfony console commands via Docker when the host has no PHP binary. Use when executing php, composer, bin/console, artisan, PHPUnit, or PHP scripts in archisandbox projects.
---

# PHP via Docker

## Rule

**Never call `php` or `composer` on the host.** This environment may have Docker but no local PHP. Always run PHP tooling inside a container.

Before running PHP commands, confirm the host has no PHP:

```bash
command -v php || echo "no host php"
```

If that prints `no host php`, use Docker for every PHP/composer step.

## Choose the container

| Context | How to run |
|---------|------------|
| One-off Composer (scaffold, install, require) | `composer:2` image |
| One-off PHP script / Symfony console | `archisandbox-php:latest` or project compose service |
| `functiondocs/` | `docker compose exec php …` from `functiondocs/` |
| `archiexample/aic/` | `docker compose run --rm php …` or `docker run` (see below) |

Prefer the project's `compose.yaml` / `docker-compose.yml` when it defines a `php` service. Fall back to `docker run` with a bind mount.

## Standard patterns

### Composer (any project path)

```bash
docker run --rm \
  -u "$(id -u):$(id -g)" \
  -v /absolute/path/to/project:/app \
  -w /app \
  composer:2 <composer-args>
```

Examples:

```bash
# install deps
docker run --rm -u "$(id -u):$(id -g)" -v "$PWD":/app -w /app composer:2 install

# require packages (disable advisory block if Flex fails)
docker run --rm -u "$(id -u):$(id -g)" -v "$PWD":/app -w /app composer:2 config policy.advisories.block false
docker run --rm -u "$(id -u):$(id -g)" -v "$PWD":/app -w /app composer:2 require symfony/validator --no-interaction
```

Use `-u "$(id -u):$(id -g)"` so files written to the bind mount are owned by the host user.

### PHP / Symfony console

```bash
docker run --rm \
  -u "$(id -u):$(id -g)" \
  -v /absolute/path/to/project:/app \
  -w /app \
  archisandbox-php:latest \
  php bin/console <args>
```

Symfony verification checklist for `archiexample/aic/`:

```bash
PROJECT=/home/arczi/Projects/archisandbox/archiexample/aci
RUN="docker run --rm -u $(id -u):$(id -g) -v $PROJECT:/app -w /app archisandbox-php:latest"

$RUN php bin/console lint:container
$RUN php bin/console debug:router
$RUN php bin/console doctrine:migrations:migrate --no-interaction
$RUN php bin/console doctrine:schema:validate
```

### Project compose exec (long-running stack)

When containers are already up:

```bash
cd functiondocs && docker compose exec php php scripts/validate-all.php
cd archiexample/aci && docker compose exec php php bin/console cache:clear
```

Use `docker compose run --rm php …` when the stack is not running but a `php` service exists in compose.

## Environment variables

Pass `.env` values into one-off runs when needed:

```bash
docker run --rm \
  -u "$(id -u):$(id -g)" \
  -v "$PROJECT":/app -w /app \
  --env-file "$PROJECT/.env" \
  archisandbox-php:latest \
  php bin/console doctrine:migrations:migrate --no-interaction
```

For DB-backed commands, ensure the database container is up and `DATABASE_URL` points at the Docker network hostname (e.g. `database`, `postgres`), not `127.0.0.1`, when running inside compose.

## Workflow

1. `cd` to the PHP project root (directory with `composer.json`).
2. Pick container: `composer:2` for Composer only; `archisandbox-php:latest` or compose `php` for runtime.
3. Bind-mount the project to `/app`, set `-w /app`.
4. Run the command; read stdout/stderr before claiming success.
5. If Composer blocks on security advisories during Symfony scaffold, set `policy.advisories.block` to `false` in that project.

## Anti-patterns

- Do not run `php`, `composer`, or `bin/console` directly on the host.
- Do not assume `which php` succeeds.
- Do not omit the volume mount; the container filesystem is ephemeral.
- Do not skip `-u "$(id -u):$(id -g)"` when the command writes files (vendor/, var/cache/).

## Images in this workspace

- `composer:2` — Composer and PHP for dependency management
- `archisandbox-php:latest` — PHP 8.5 + Composer for app runtime and console
- `functiondocs` compose service `php` — built from `functiondocs/docker/Dockerfile` (composer:2 base)
