---
name: laravel-docker-development
description: Develop and maintain Laravel applications whose PHP runtime is provided by Docker Compose. Use for Composer, Artisan, migrations, formatting, debugging, Laravel Boost, or browser verification when host PHP must not be used.
---

# Laravel Docker Development

Run Laravel work through the project's Docker Compose services and keep the host machine independent of the PHP toolchain.

## Discover the Runtime

1. Read `compose.yaml`, `compose.yml`, or `docker-compose.yml` and the repository instructions.
2. Run `docker compose config --services` when the PHP service name is not explicit.
3. Prefer an already-running PHP service. In this project it is `app`.
4. Inspect state with `docker compose ps`; start the declared stack only when the task requires it.

## Run Commands

Use these forms, replacing `app` only when the Compose file declares another PHP service:

```sh
docker compose exec -T app php artisan <command> --no-interaction
docker compose exec -T app composer <command> --no-interaction
docker compose exec -T app php vendor/bin/pint --dirty --format agent
```

Do not run `php`, `composer`, `artisan`, or project vendor binaries on the host while the Docker runtime is available. Do not hard-code container IDs or names; Compose service names are portable across machines.

## Make Changes Safely

- Confirm installed dependency versions before relying on framework APIs.
- Use Artisan generators through Docker for Laravel-owned classes.
- Keep source code bind-mounted so edits remain on the host and execute in the container.
- Do not put secrets in Compose files, images, Git, or command output.
- Treat database migrations and dependency updates as state-changing operations and inspect their impact first.

## Verify Through the Application

Follow the repository's verification policy. If automated tests are intentionally disabled, do not add test tools or test scaffolding. Verify through the real browser or application UI, then inspect relevant routes, migration status, application logs, browser logs, syntax, and formatting.

Useful checks:

```sh
docker compose exec -T app php artisan about
docker compose exec -T app php artisan route:list --except-vendor
docker compose exec -T app php artisan migrate:status
docker compose exec -T app php vendor/bin/pint --dirty --format agent
```

Report exactly which UI flow and supporting checks were completed.
