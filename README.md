# TSM Agenda (TripleStepMadness)

PWA-dagprogramma met Laravel 13, MySQL (`tsm_agenda`), Bootstrap (publiek) en Laravel Breeze (admin-login).

## Lokaal starten

```bash
cp .env.example .env
php artisan key:generate

# SQLite voor lokaal testen (in .env):
# DB_CONNECTION=sqlite

composer install
npm install && npm run build
php artisan migrate:fresh --seed
```

Met **Laravel Herd** is `php artisan serve` niet nodig (bijv. `https://tsm-app.test/`).

- **Agenda (PWA):** `/`
- **Admin:** `/login`  
  - E-mail: `admin@triplestepmadness.test`  
  - Wachtwoord: `password` (standaard factory)

## Shared hosting (productie)

1. Document root op `public/` zetten.
2. `.env` met MySQL:

   ```env
   DB_CONNECTION=mysql
   DB_DATABASE=tsm_agenda
   DB_HOST=...
   DB_USERNAME=...
   DB_PASSWORD=...
   APP_URL=https://jouw-domein.nl
   ```

3. `php artisan migrate --force` en eventueel `php artisan db:seed --force`.
4. `php artisan storage:link`
5. **CRON** (elke minuut) — kies één optie:

   **SSH / shell (aanbevolen):**

   ```cron
   * * * * * cd /pad/naar/app && php artisan schedule:run >> /dev/null 2>&1
   ```

   **Alleen HTTP (shared hosting):** zet `CRON_TOKEN` in `.env` en roep elke minuut aan:

   ```text
   https://jouw-domein.nl/cron/schedule?token=JOUW_CRON_TOKEN
   ```

   Dat voert `schedule:run` uit (o.a. `notifications:send-due` voor geplande push).

6. HTTPS inschakelen (vereist voor PWA en push).

## Functies

**Publiek (PWA)**

- Dagprogramma met tijdssloten, lessen, dansstijl en lesgroep
- Live klok en “nu bezig” op de huidige dag
- Lesgroep kiezen + filter; device-registratie
- **Web Push** — meldingen inschakelen via menu
- PWA manifest, service worker, installatiebanner

**Admin**

- Dashboard + bezoekersoverzicht
- **Dagen** — CRUD + programma-editor (tijdsloten & lessen)
- **Lesgroepen** — CRUD
- **Meldingen** — push direct of gepland (goedemorgen)
- **Instellingen** — app actief/inactief, eventnaam, tijdzone

## Admin-routes

| Route | Beschrijving |
|-------|--------------|
| `/admin` | Dashboard |
| `/admin/days` | Evenementdagen |
| `/admin/days/{id}/schedule` | Tijdsloten en lessen per dag |
| `/admin/lesson-groups` | Lesgroepen |
| `/admin/notifications` | Push-campagnes |
| `/admin/settings` | App aan/uit, eventnaam, tijdzone |

Publieke registratie is uitgeschakeld; maak extra admins via `php artisan tinker` of een seeder.

### Push configureren

```bash
php artisan tsm:vapid   # sleutels naar .env kopiëren
php artisan migrate
```

Op de server: CRON `* * * * * php artisan schedule:run` (stuurt geplande campagnes).

## API (samenvatting)

- `GET /api/settings`
- `GET /api/days`
- `GET /api/days/{id}/schedule`
- `POST /api/devices` — `{ "uuid": "..." }`
- `PUT /api/devices/{uuid}/group` — `{ "lesson_group_id": 1 }`
- `GET /api/push/config`
- `POST /api/push/subscribe` — apparaat + push keys
- `DELETE /api/push/subscribe`

Alle API-endpoints respecteren **app actief** (503 wanneer inactief).