# TSM Agenda (TripleStepMadness)

PWA-dagprogramma met Laravel 13, SQLite (productie) of MySQL (lokaal), Bootstrap (publiek) en Laravel Breeze (admin-login).

## Lokaal starten

```bash
cp .env.example .env
php artisan key:generate
touch database/database.sqlite   # bij DB_CONNECTION=sqlite

composer install
npm install && npm run build
php artisan migrate:fresh --seed
php artisan tsm:create-admin --email=admin@triplestepmadness.test --name="TSM Admin" --password=password
```

Met **Laravel Herd**: bijv. `https://tsm-app.test/`

- **Agenda (PWA):** `/`
- **Admin:** `/login` (account via `tsm:create-admin`)

## Productie (VPS / SFTP)

- **URL:** https://agenda.triplestepmadness.nl
- **Live deploy (checklist):** [docs/LIVE-DEPLOY.md](docs/LIVE-DEPLOY.md) ← start hier bij updates
- Transmit: [deploy/TRANSMIT.md](deploy/TRANSMIT.md)
- Uitgebreid: [docs/DEPLOY-SFTP.md](docs/DEPLOY-SFTP.md)
- Terugmelding server: [docs/TERUGMELDEN.md](docs/TERUGMELDEN.md)
- Hosting-info: [docs/HOSTING.md](docs/HOSTING.md)

Server draait **cron** elke minuut: `php artisan schedule:run` (geplande push + dagelijkse opschoning).

## Functies

**Publiek (PWA)**

- Dagprogramma met tijdssloten, lessen, dansstijl en lesgroep
- Live klok en “nu bezig” op de huidige dag
- Lesgroep kiezen + filter; device-registratie
- **Web Push** — meldingen inschakelen via menu
- PWA manifest, service worker, installatie-hulp in menu

**Admin**

- Dashboard + bezoekersoverzicht
- **Dagen** — CRUD + programma-editor (tijdsloten & lessen)
- **Lesgroepen**, docenten, locaties — CRUD
- **Meldingen** — push direct of gepland
- **Instellingen** — app actief/inactief, eventnaam, tijdzone

## Artisan (TSM)

| Commando | Doel |
|----------|------|
| `php artisan tsm:create-admin --email=... --name=...` | Eerste admin (optioneel `--password`) |
| `php artisan tsm:reset-admin-password --email=...` | Wachtwoord resetten (optioneel `--password`, `--make-admin`) |
| SFTP → `storage/app/tsm-triggers/*.json` | Zelfde zonder shell (zie [deploy/triggers/README.md](deploy/triggers/README.md)) |
| `php artisan tsm:vapid` | VAPID-sleutels voor Web Push |
| `php artisan tsm:prune-old-data` | Oude sessies en campagnes opruimen |

## Push configureren

```bash
php artisan tsm:vapid
php artisan migrate
```

## API (samenvatting)

- `GET /api/settings`
- `GET /api/days`
- `GET /api/days/{id}/schedule`
- `POST /api/devices` — `{ "uuid": "..." }`
- `PUT /api/devices/{uuid}/group` — `{ "lesson_group_id": 1 }`
- `GET /api/push/config`
- `POST /api/push/subscribe`
- `DELETE /api/push/subscribe`

Alle API-endpoints respecteren **app actief** (503 wanneer inactief).