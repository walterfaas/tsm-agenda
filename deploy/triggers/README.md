# SFTP-triggers (zonder SSH)

Als je wel **SFTP** hebt maar geen shell: upload een JSON-bestand; de server verwerkt het via de bestaande cron (`schedule:run`, elke minuut).

## Eenmalig op de server

In `/agenda/.env` (bewerken via SFTP, **niet** overschrijven met je lokale `.env`):

```env
TSM_SFTP_TRIGGER_TOKEN=eentoegevoegde-lange-random-string
```

Genereer lokaal bijvoorbeeld: `openssl rand -hex 32`

Na de volgende deploy (of handmatig `config:cache` op server) is de token actief.

## Wachtwoord resetten

1. Kopieer `reset-admin-password.example.json` naar bijvoorbeeld `reset-admin-password.json`.
2. Vul `email`, `token` en optioneel `password` (leeg = automatisch gegenereerd) en `make_admin` in.
3. Upload naar op de server:

   **`/agenda/storage/app/tsm-triggers/reset-admin-password.json`**

   (map `tsm-triggers` mag je via SFTP aanmaken.)

4. Wacht ~1 minuut. Open via SFTP:

   **`/agenda/storage/logs/tsm-triggers.log`**

   Daar staat het nieuwe wachtwoord bij succes. Het trigger-bestand is dan verwijderd.

5. Bij fouten: het JSON-bestand heet dan `reset-admin-password.json.failed`; details staan in `tsm-triggers.log`.

## Veiligheid

- Deel de token niet in Git; alleen in server-`.env` en in je lokale kopie van het trigger-bestand.
- Verwijder mislukte `*.failed` bestanden na het oplossen.
- Upload `deploy/triggers/` niet naar productie (staat in upload-exclude); alleen het JSON-bestand in `storage/app/tsm-triggers/`.