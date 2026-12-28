<?php

namespace App\Console\Commands;

use App\Services\AdminPasswordResetService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Throwable;

class ProcessSftpTriggers extends Command
{
    protected $signature = 'tsm:process-sftp-triggers';

    protected $description = 'Verwerk trigger-bestanden uit storage/app/tsm-triggers (upload via SFTP)';

    public function __construct(
        private AdminPasswordResetService $passwordResets,
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $expectedToken = (string) config('tsm.sftp_trigger_token');

        if ($expectedToken === '') {
            return self::SUCCESS;
        }

        $directory = storage_path('app/tsm-triggers');

        if (! is_dir($directory)) {
            return self::SUCCESS;
        }

        foreach (File::glob($directory.'/*.json') ?: [] as $path) {
            $basename = basename($path);

            if (Str::endsWith($basename, '.example.json')) {
                continue;
            }

            $this->processFile($path, $expectedToken);
        }

        return self::SUCCESS;
    }

    private function processFile(string $path, string $expectedToken): void
    {
        $basename = basename($path);
        $raw = file_get_contents($path);

        if ($raw === false) {
            $this->failTrigger($path, 'Kon bestand niet lezen.');

            return;
        }

        try {
            $payload = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
        } catch (Throwable) {
            $this->failTrigger($path, 'Ongeldige JSON.');

            return;
        }

        if (! is_array($payload)) {
            $this->failTrigger($path, 'JSON moet een object zijn.');

            return;
        }

        $token = (string) ($payload['token'] ?? '');

        if ($token === '' || ! hash_equals($expectedToken, $token)) {
            $this->failTrigger($path, 'Ongeldige of ontbrekende token.');

            return;
        }

        $action = (string) ($payload['action'] ?? '');

        try {
            if ($action === 'reset-admin-password') {
                $this->handleResetAdminPassword($path, $payload);
            } else {
                $this->failTrigger($path, "Onbekende action [{$action}].");
            }
        } catch (Throwable $exception) {
            $this->failTrigger($path, $exception->getMessage());
        }
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function handleResetAdminPassword(string $path, array $payload): void
    {
        $email = (string) ($payload['email'] ?? '');

        if ($email === '') {
            $this->failTrigger($path, 'Veld email is verplicht.');

            return;
        }

        $password = isset($payload['password']) ? (string) $payload['password'] : null;
        $makeAdmin = (bool) ($payload['make_admin'] ?? false);

        $result = $this->passwordResets->reset(
            $email,
            $password !== '' ? $password : null,
            $makeAdmin,
        );

        $this->logTrigger(
            "reset-admin-password OK voor {$result['email']}".
            ($result['made_admin'] ? ' (is_admin gezet)' : '').
            "\nNieuw wachtwoord: {$result['plain_password']}",
        );

        File::delete($path);
    }

    private function failTrigger(string $path, string $message): void
    {
        $basename = basename($path);
        $this->logTrigger("FOUT [{$basename}]: {$message}");
        File::move($path, $path.'.failed');
    }

    private function logTrigger(string $message): void
    {
        $line = '['.now()->toIso8601String().'] '.$message.PHP_EOL;
        File::append(storage_path('logs/tsm-triggers.log'), $line);
    }
}