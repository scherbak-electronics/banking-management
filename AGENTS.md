# Monobank Export — Codex Instructions

## Runtime

- This Laravel application runs in Docker Compose. Do not use host PHP or Composer for project work.
- The application service is `app`. Prefix PHP, Composer, Artisan, and Pint commands with `docker compose exec -T app`.
- Examples:
  - `docker compose exec -T app php artisan route:list`
  - `docker compose exec -T app composer show --direct`
  - `docker compose exec -T app php vendor/bin/pint --dirty --format agent`
- If containers are not running, inspect them with `docker compose ps` and start the stack with `docker compose up -d --build`.
- Use `--no-interaction` for Artisan and Composer commands that may prompt.

## Verification Policy

- This project intentionally has no automated test suite. Do not create a `tests/` directory or install PHPUnit, Pest, Mockery, Faker, or related packages unless the user changes this policy.
- Verify behavior through the actual Filament interface in a browser and, when relevant, the Monobank API workflow.
- Also use focused non-test checks where useful: `php artisan about`, `php artisan route:list`, `php artisan migrate:status`, recent application/browser logs, `php -l`, and Laravel Pint.
- Never create production-like records through Tinker merely to verify a change. Prefer the application interface and read-only inspection.

## Laravel and Project Conventions

- Before using a Laravel ecosystem API, confirm installed package versions and use Laravel Boost documentation tools when available.
- Follow neighboring files and existing project structure. Reuse existing services and Filament components before adding abstractions.
- Create Laravel classes with `php artisan make:*` through Docker when an appropriate generator exists.
- Use explicit parameter and return types, constructor property promotion, braces for control structures, and descriptive names.
- Use named routes and `route()` for application links.
- Do not add or change dependencies without user approval.
- Run `docker compose exec -T app php vendor/bin/pint --dirty --format agent` after changing PHP files.

## Codex and Laravel Boost

- Project Codex skills live in `.agents/skills/`. Activate a relevant skill whenever its description matches the work.
- Laravel Boost is exposed to Codex as the `laravel-boost` MCP server through `.codex/config.toml`; it is launched inside Docker.
- Prefer Boost tools for Laravel documentation, database schema inspection, read-only database queries, URLs, and recent browser logs when those tools are available.
- `php artisan boost:update` must run inside Docker. After updating Boost, preserve these project-specific Docker and no-automated-tests rules.

## Data and Repository Safety

- Never commit `.env`, API tokens, exported banking files, database contents, or other customer data.
- The Monobank API token is entered through the application and stored encrypted in the database; it does not belong in environment examples or Git.
- `docs/` is local-only and ignored. Never delete `docs/access.h`.
- Keep generated runtime data out of Git, including logs, caches, and export files.

## Git

- Do not add a `codex/` prefix to branch names.
- Preserve unrelated user changes and inspect the diff before committing.
