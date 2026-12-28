# Deploy via SFTP (geen shell op server)

Productie: **https://agenda.triplestepmadness.nl**  
Servermap: `/agenda` (in container: `/var/www/html`, document root `public/`).

## Lokaal bouwen

**Altijd vóór upload:** alleen productie-`vendor/` meenemen.

```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build
```

Ontwikkelpakketten (PHPUnit, enz.) zitten na een gewone `composer install` wél in `vendor/`; die map upload je dan per ongeluk mee. `--no-dev` voorkomt dat.

Controleer vóór upload:

```bash
php artisan migrate:fresh --seed   # lokaal met SQLite
php artisan test
php artisan config:cache && php artisan route:cache && php artisan view:cache
php artisan config:clear && php artisan route:clear && php artisan view:clear
```

## Upload

**Wel:** `app/`, `bootstrap/` (zonder `bootstrap/cache/*.php`), `config/`, `database/migrations/`, `database/seeders/`, `public/` (inclusief `public/build/`), `resources/`, `routes/`, `vendor/`, `artisan`, `composer.json`, `composer.lock`

**Niet:** zie [../deploy/upload-exclude.txt](../deploy/upload-exclude.txt)

- Geen `.env` (blijft op server)
- Geen `database/database.sqlite` (live data)
- Geen `storage/` (live logs/cache op server)
- Geen `docs/` (ontwikkelnotities; niet nodig op server)
- Geen `node_modules/`, `.git/`, `tests/`

Geen symlinks in pakket; `public/storage` wordt op de server aangemaakt.

## Eerste livegang (twee stappen)

1. **Upload** code naar `/agenda` (zie uitsluitlijst). **Nog geen** `.deploy` — migrate/cache faalt zonder server-`.env`.
2. Serverbeheer zet `.env` op de server (`APP_KEY`, VAPID, …).
3. Daarna **`.deploy`** in `/agenda` → artisan-stappen + log in `storage/logs/deploy.log`.

## Deploy trigger (updates)

Na upload: leeg bestand **`.deploy`** in `/agenda` plaatsen. Binnen ~1 minuut draait de server:

```text
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Log: `storage/logs/deploy.log`. Daarna verdwijnt `.deploy`.

## Database

SQLite: `database/database.sqlite` op de server (niet overschrijven bij upload).  
Config: `DB_CONNECTION=sqlite`, WAL + busy_timeout in `config/database.php`.

## Eerste admin

Eenmalig op server (als het platform dat toestaat) of lokaal dokumenteren voor operator:

```bash
php artisan tsm:create-admin --email=... --name="..." 
```

Zonder `--password` wordt een eenmalig wachtwoord getoond.

Bestaand account, nieuw wachtwoord (geen e-mail nodig):

```bash
php artisan tsm:reset-admin-password --email=...
```

Optioneel: `--password=...` of `--make-admin` als het account geen admin-rechten heeft.

## Cron op server

Elke minuut: `php artisan schedule:run` (geplande push + dagelijkse opschoning).

## Terugmelding VPS

Invullen in [TERUGMELDEN.md](TERUGMELDEN.md) en naar serverbeheer sturen.