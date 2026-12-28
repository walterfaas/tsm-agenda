<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\AdminPasswordResetService;
use Illuminate\Console\Command;

class ResetAdminPassword extends Command
{
    protected $signature = 'tsm:reset-admin-password
                            {--email= : E-mailadres van de bestaande gebruiker}
                            {--password= : Nieuw wachtwoord (anders wordt een eenmalig wachtwoord gegenereerd)}
                            {--make-admin : Zet is_admin op true als dat nog niet zo is}';

    protected $description = 'Reset het wachtwoord van een bestaande gebruiker (zonder e-mail, voor serverbeheer)';

    public function __construct(
        private AdminPasswordResetService $passwordResets,
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $email = strtolower(trim((string) $this->option('email')));

        if ($email === '') {
            $this->error('Geef --email= op.');

            return self::FAILURE;
        }

        if (! User::query()->where('email', $email)->exists()) {
            $this->error("Geen gebruiker met e-mail {$email}. Gebruik tsm:create-admin om een account aan te maken.");

            return self::FAILURE;
        }

        $plainPassword = (string) $this->option('password');
        $generated = $plainPassword === '';

        $result = $this->passwordResets->reset(
            $email,
            $generated ? null : $plainPassword,
            (bool) $this->option('make-admin'),
        );

        $this->info("Wachtwoord bijgewerkt voor: {$result['email']}");

        if ($result['made_admin']) {
            $this->info('Gebruiker heeft nu admin-rechten.');
        }

        if ($result['generated']) {
            $this->newLine();
            $this->line('Nieuw eenmalig wachtwoord (bewaar veilig, wordt niet opnieuw getoond):');
            $this->line($result['plain_password']);
        }

        return self::SUCCESS;
    }
}