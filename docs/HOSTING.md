# TSM Agenda — hosting-specificatie

Productie-URL: **https://agenda.triplestepmadness.nl**

Voor **SFTP-deploy zonder shell** (Docker PHP-FPM + nginx): zie [DEPLOY-SFTP.md](DEPLOY-SFTP.md).  
Terugmelding checklist: [TERUGMELDEN.md](TERUGMELDEN.md).

## Samenvatting

| Onderdeel | Keuze |
|-----------|--------|
| Applicatie | Laravel 13 monolith (PWA + admin) |
| PHP | **8.4** (FPM-container); platform pin in `composer.json` |
| Database | **SQLite** (`database/database.sqlite`), WAL + busy_timeout |
| Document root | `public/` |
| TLS | Reverse proxy; app ziet HTTP + `X-Forwarded-Proto: https` |
| Proxy trust | Private ranges in `bootstrap/app.php` |
| Cron | Server: `schedule:run` elke minuut (geen HTTP-cron in app) |
| Deploy | Lokaal bouwen, SFTP upload, trigger `.deploy` |

## Vereiste PHP-extensies

Minimaal: `ctype`, `curl`, `dom`, `fileinfo`, `mbstring`, `openssl`, `pdo_sqlite`, `tokenizer`, `xml`, `bcmath`, `intl`, `opcache`, **`gd`** (docent-profielfoto’s; anders HTTP 500 bij upload).

Alternatief: `imagick` + `IMAGE_DRIVER=imagick` in `.env` (standaard is `gd`).

Verifieer met `composer check-platform-reqs --no-dev` op de buildmachine.

## Omgeving (.env op server)

- Nooit lokale `.env` uploaden.
- Zie `.env.example`: `APP_URL`, `APP_KEY`, VAPID, `LOG_CHANNEL=daily`, `APP_DEBUG=false`.
- Mail standaard `MAIL_MAILER=log`; SMTP alleen nodig voor echte wachtwoord-reset-mails.

## Opslag

- Uploadpakket (~50–80 MB): code + `vendor/` + `public/build/`, geen `node_modules`/`storage`/`.env`.
- SQLite + logs groeien beperkt; scheduler ruimt sessies en oude campagnes (>90 d) op.

## Routes (overzicht)

| URL | Toegang |
|-----|---------|
| `/` | Publiek — PWA |
| `/login`, `/admin/*` | Admin-auth |
| `/api/*` | Publieke API (throttle) |

## Lokaal vs productie

| | Lokaal | Productie VPS |
|---|--------|----------------|
| DB | SQLite of MySQL | SQLite op server |
| Admin | `tsm:create-admin` | `tsm:create-admin` (eenmalig) |
| Assets | `npm run build` | Zelfde build mee in upload |