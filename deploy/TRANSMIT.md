# Transmit 5 — upload naar productie

Doelmap op server: **`/agenda`** (Laravel-root; nginx gebruikt `/agenda/public`).

**Vóór upload:** `composer install --no-dev --optimize-autoloader` (anders zitten PHPUnit e.d. in `vendor/` op productie).

## Aanbevolen: alleen “wél”-mappen uploaden

Links: `tsm-agenda` op je Mac. Rechts: `/agenda`.

Sleep of upload:

`app`, `bootstrap`, `config`, `database`, `public`, `resources`, `routes`, `vendor`, `artisan`, `composer.json`, `composer.lock`

### Let op bij `bootstrap/` en `database/`

- **Niet** uploaden: `bootstrap/cache/packages.php`, `bootstrap/cache/services.php`
- **Niet** uploaden: `database/database.sqlite`

### Nooit naar productie (hele map of bestand)

`.env`, `storage`, `node_modules`, `.git`, `tests`, `docs`, `deploy`

---

## Sync met regels (optioneel)

Synchroniseer project → `/agenda` met **exclude rules** uit [upload-exclude.txt](upload-exclude.txt).

`.env.example` **niet** uitsluiten bij eerste inrichting; bij updates hoef je die meestal niet meer.

Preview van sync altijd even nakijken in Transmit.

---

## Deploy na upload

1. Nieuw leeg bestand: `/agenda/.deploy`
2. Lees `/agenda/storage/logs/deploy.log`

Geen `.deploy` zetten zonder werkende `.env` op de server (eerste keer).