# Nexus — project context for Claude Code

## Running the project

This project runs in DDEV via WSL. All PHP and npm commands run inside the DDEV container:

```bash
wsl bash -c "cd /mnt/c/Users/Marco/Documents/Projects/Nexus && ddev exec bash -c '<command>'"
```

Common commands:
- `ddev exec php artisan <command>` — Artisan
- `ddev exec bash -c 'vendor/bin/pest'` — run tests
- `ddev exec bash -c 'vendor/bin/phpstan analyse --memory-limit=512M'` — static analysis
- `ddev exec bash -c 'vendor/bin/pint'` — code formatting
- `wsl bash -c "source ~/.nvm/nvm.sh && cd /mnt/c/Users/Marco/Documents/Projects/Nexus && node node_modules/vite/bin/vite.js build"` — build assets (run directly in WSL, not via DDEV, to avoid Mutagen sync lag)
- Append `--watch` to the build command above to auto-rebuild on SCSS/JS changes during development

The site is available at https://nexus.ddev.site.

## Architecture

This is a **modular monolith**. The full architecture is in `Nexus-Architecture.md`. Key rules:

- Modules live in `app/Modules/<Module>/`. Each module owns its domain.
- Core infrastructure lives in `app/Core/`. Modules import only from `app/Core/<Capability>/Contracts/`.
- Shared utilities live in `app/Shared/`. No dependencies on Core or Modules.
- Module registration is in `config/modules.php`. One entry per module.
- Architecture boundaries are enforced by Pest tests in `tests/Architecture/`.

## Mandatory coding rules

- `declare(strict_types=1)` in every PHP file (enforced by Pint and architecture tests).
- All code, comments, identifiers, tests, and documentation in **English**.
- No inline `style` attributes in Blade templates.
- No `<style>` blocks or `onclick` handlers in Blade templates.
- All styling goes through the SCSS design token system in `resources/scss/`.
- All JS behavior goes in external ES modules under `resources/js/` or a module's `resources/js/`.
- ULIDs are stored and compared in lowercase.
- Controllers are thin: one action call, then a response.

## Quality gates (run before committing)

```bash
vendor/bin/pint
vendor/bin/phpstan analyse --memory-limit=512M
vendor/bin/pest
npm run build
```

## Module table prefix convention

Each module uses a stable snake_case prefix: `music_`, `smart_home_`, `fitness_`, etc.
Core infrastructure tables use `core_`. Framework tables (`jobs`, `migrations`, `failed_jobs`) are exceptions.
