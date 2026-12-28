# Terugmelding ontwikkelkant → VPS (agenda.triplestepmadness.nl)

Invullen door Walter / ontwikkelaar na lokale verificatie. Geen geheimen in dit bestand — alleen namen van variabelen en meetresultaten.

## 1. SQLite

| Vraag | Antwoord |
|-------|----------|
| Werkt de app met SQLite? | **Ja** — `DB_CONNECTION=sqlite`, bestand `database/database.sqlite`. |
| `migrate:fresh --seed` lokaal getest? | **Ja** (SQLite, dec 2025) |
| Testsuite groen? | **Ja** — 24 tests (`php artisan test`) |
| MySQL-specifieke code? | **Geen** aangetroffen (geen ruwe MySQL-functies in app/migrations). |
| SQLite WAL / busy_timeout | **Ja** — `journal_mode=WAL`, `busy_timeout=5000` in `config/database.php`. |

## 2. PHP-platform

| Item | Waarde |
|------|--------|
| Lokale PHP-versie bij build | **8.4.29** (Herd CLI: `php84`; site `agenda.triplestepmadness.nl` lokaal: `tsm-app.test` → `X-Powered-By: PHP/8.4.29`) |
| `composer.json` platform pin | `8.4.0` |
| Output `composer check-platform-reqs --no-dev` | Op PHP 8.4.29 alles **success**: ext-curl, dom, fileinfo, mbstring, openssl, tokenizer, xml, json, filter, hash, iconv, libxml, pcre, session (+ ctype/mbstring via polyfills). **`pdo_sqlite`** aanwezig op PHP 8.4 (nodig voor SQLite, staat niet altijd in Composer-lijst). |

**Extra extensies boven serverlijst nodig?**  
Web Push (`minishlink/web-push`): standaard **openssl**, **mbstring**, **curl** — **gmp** normaal niet vereist. Meld afwijking als `check-platform-reqs` faalt.

## 3. Reverse proxy

| Item | Status |
|------|--------|
| `trustProxies` private ranges | **Geconfigureerd** in `bootstrap/app.php` |
| `APP_URL` productie | `https://agenda.triplestepmadness.nl` |

## 4. Configuratie

| Item | Status |
|------|--------|
| `.env.example` compleet | **Ja** (zie repo-root) |
| `env()` alleen in `config/*` | **Ja** in applicatiecode |
| Productie `APP_DEBUG` | `false` in `.env.example` |
| `LOG_CHANNEL` / `LOG_DAILY_DAYS` | `daily` / `14` in `.env.example` |

### Mail

| Vraag | Antwoord |
|-------|----------|
| Verstuurt de app mail? | **Optioneel** — Breeze wachtwoord-reset (`/forgot-password`). |
| Standaard productie | `MAIL_MAILER=log` (geen echte e-mail). |
| SMTP nodig? | Alleen als admins wachtwoord-reset per e-mail willen; dan SMTP laten inrichten door VPS. |

## 5. Cron

| Item | Status |
|------|--------|
| HTTP `/cron/schedule` | **Verwijderd** — alleen server-cron `schedule:run`. |
| Taken in scheduler | Zie punt 5 hieronder (`schedule:list`) |

## 6. Opslag

| Item | Schatting |
|------|-----------|
| Uploadpakket (vendor + public/build, zonder storage) | **~50–80 MB** *(na build meten: `du -sh` op uploadset)* |
| Database SQLite per jaar | **< 5 MB** (event + devices + push; campagnes worden na 90 dagen opgeruimd) |
| Storage op server | Vooral **daily logs** (14 dagen); geen admin-afbeeldinguploads in huidige app. |
| Opschoning | `tsm:prune-old-data` dagelijks 03:15 — oude sessies + verzonden campagnes > 90 dagen |

## 7. Deploy zonder shell

| Item | Status |
|------|--------|
| `.deploy` trigger voldoende? | **Ja** — migrate + config/route/view cache |
| Uitsluitlijst SFTP | [deploy/upload-exclude.txt](../deploy/upload-exclude.txt) |
| Documentatie | [DEPLOY-SFTP.md](DEPLOY-SFTP.md) |

## 8. Eerste admin

| Item | Waarde |
|------|--------|
| Commando | `php artisan tsm:create-admin --email=<adres> --name="<naam>"` |
| Wachtwoord | Optioneel `--password=...`; anders eenmalig gegenereerd op stdout |
| Seeders | **Geen** standaard-admin meer in `DatabaseSeeder` |

Lokaal demo-admin na migrate:

```bash
php artisan migrate:fresh --seed
php artisan tsm:create-admin --email=admin@voorbeeld.nl --name="TSM Admin"
```

## 9. Beveiliging

| Item | Status |
|------|--------|
| Login rate limit | `LoginRequest` (5 pogingen) + route `throttle:10,1` op POST `/login` |
| API schrijfacties | Throttle in `routes/api.php` |
| Publieke registratie | Uit (geen register-route) |

## 10. Geplande taken (`php artisan schedule:list`)

*(na deploy lokaal invullen — verwacht:)*

| Taak | Schema |
|------|--------|
| `notifications:send-due` | Every minute |
| `tsm:prune-old-data` | Daily at 03:15 |

---

**Verificatie PHP 8.4 (dec 2025):** `migrate:fresh --seed`, 24/24 tests, `config/route/view:cache` op PHP 8.4.29 geslaagd.

**Handtekening / datum:** Walter — 23 dec 2025