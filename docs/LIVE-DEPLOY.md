# Live zetten (productie)

**URL:** https://agenda.triplestepmadness.nl  
**Servermap:** `/agenda` (SFTP-only, geen SSH voor ons)  
**Deploy-trigger:** leeg bestand `/agenda/.deploy` → log: `storage/logs/deploy.log`

## Snelle checklist

1. [ ] Lokaal bouwen (PHP 8.4)
2. [ ] SFTP-upload (wel/niet volgens lijst hieronder)
3. [ ] Leeg bestand `.deploy` in `/agenda` zetten
4. [ ] `storage/logs/deploy.log` controleren (`=== klaar: OK ===`)
5. [ ] Site testen (agenda + eventueel admin)

---

## 1. Lokaal bouwen

**Vóór elke upload** opnieuw bouwen met alleen productie-dependencies. Anders belandt `vendor/` met **ontwikkelpakketten** (PHPUnit, Pint, enz.) op de live-site. Die zijn niet via het web te openen, maar horen daar niet thuis en kosten schijfruimte.

In de projectmap:

```bash
cd ~/Repositories/tsm-agenda
herd use php@8.4   # of: herd php / php84
composer install --no-dev --optimize-autoloader
npm ci && npm run build
```

Controle (optioneel): na `--no-dev` hoort `vendor/phpunit` niet meer te bestaan.

Optioneel vóór upload:

```bash
php artisan test
```

**Niet** lokaal `config:cache` / `route:cache` in het pakket stoppen — dat doet de server bij deploy.

---

## 2. SFTP (Transmit)

Verbinding: zoals ingesteld bij serverbeheer (vaak SFTP, map **`/agenda`**).

### Wél uploaden (gewijzigd of alles bij eerste keer)

| Pad |
|-----|
| `app/` |
| `bootstrap/` (niet `bootstrap/cache/*.php`) |
| `config/` |
| `database/migrations/`, `database/seeders/`, `database/factories/`, `database/.gitignore` |
| `public/` **inclusief** `public/build/` en `public/vendor/` (Bootstrap voor PWA) |
| `resources/` |
| `routes/` |
| `vendor/` |
| `artisan`, `composer.json`, `composer.lock` |

Bij twijfel: alle bovenstaande mappen syncen; zie uitsluitingen.

### Nooit overschrijven op productie

| Pad | Reden |
|-----|--------|
| **`.env`** | Geheimen + serverconfig (alleen op server bewerken indien nodig) |
| **`database/database.sqlite`** | Live database |
| **`storage/`** | Live logs, sessies, uploads |
| `node_modules/`, `.git/`, `tests/`, `docs/` | Niet nodig op server |

Uitsluitpatronen: [deploy/upload-exclude.txt](../deploy/upload-exclude.txt)  
Transmit-tips: [deploy/TRANSMIT.md](../deploy/TRANSMIT.md)

### Eerste livegang vs. updates

| Situatie | `.env` | `.deploy` |
|----------|--------|-----------|
| Eerste keer (geen `.env` op server) | Serverbeheer vult in | Pas na werkende `.env` |
| Normale update | Niet uploaden | Na upload |

---

## 3. Deploy starten

In Transmit: nieuw **leeg** bestand `/.deploy` op de server (in `/agenda`, naast `artisan`).

Binnen ~1 minuut op server openen: **`/agenda/storage/logs/deploy.log`**

Verwacht o.a.:

- `artisan migrate --force`
- `artisan storage:link` (eerste keer / indien nodig)
- `artisan config:cache` / `route:cache` / `view:cache`
- `=== klaar: OK ===`

Bij fouten: log volledig bewaren; niet opnieuw blind `.deploy` zetten tot oorzaak duidelijk is.

---

## 4. Na deploy testen

- https://agenda.triplestepmadness.nl (agenda)
- https://agenda.triplestepmadness.nl/login (admin)
- Push/meldingen: alleen als VAPID in server-`.env` staat

---

## Handig voor serverbeheer (wij hebben geen shell)

- Admin aanmaken: `php artisan tsm:create-admin --email=... --name="..."`
- Wachtwoord vergeten (geen werkende mail): `php artisan tsm:reset-admin-password --email=...` (optioneel `--password=...`, `--make-admin`)
- **Zonder SSH:** JSON-trigger via SFTP — zie [deploy/triggers/README.md](../deploy/triggers/README.md)
- VAPID: `php artisan tsm:vapid` → in `.env`
- `APP_KEY`: `php artisan key:generate` (eenmalig)

---

## Zie ook

- [DEPLOY-SFTP.md](DEPLOY-SFTP.md) — uitgebreider
- [TERUGMELDEN.md](TERUGMELDEN.md) — hosting-antwoord VPS
- [README.md](../README.md) — lokaal ontwikkelen