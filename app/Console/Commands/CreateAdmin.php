<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CreateAdmin extends Command
{
    protected $signature = 'tsm:create-admin
                            {--email= : Admin e-mailadres}
                            {--name= : Weergavenaam}
                            {--password= : Wachtwoord (anders wordt een eenmalig wachtwoord gegenereerd)}';

    protected $description = 'Maak een admin-gebruiker aan (zonder interactie, voor serverinrichting)';

    public function handle(): int
    {
        $email = (string) $this->option('email');
        $name = (string) $this->option('name');

        if ($email === '' || $name === '') {
            $this->error('Geef --email= en --name= op.');

            return self::FAILURE;
        }

        if (User::query()->where('email', $email)->exists()) {
            $this->error("Er bestaat al een gebruiker met e-mail {$email}.");

            return self::FAILURE;
        }

        $plainPassword = (string) $this->option('password');
        $generated = false;

        if ($plainPassword === '') {
            $plainPassword = Str::password(16);
            $generated = true;
        }

        User::query()->create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($plainPassword),
            'is_admin' => true,
            'email_verified_at' => now(),
        ]);

        $this->info("Admin aangemaakt: {$email}");

        if ($generated) {
            $this->newLine();
            $this->line('Eenmalig wachtwoord (bewaar veilig, wordt niet opnieuw getoond):');
            $this->line($plainPassword);
        }

        return self::SUCCESS;
    }
}