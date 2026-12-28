<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminPasswordResetService
{
    /**
     * @return array{email: string, plain_password: string, generated: bool, made_admin: bool}
     */
    public function reset(string $email, ?string $plainPassword = null, bool $makeAdmin = false): array
    {
        $email = strtolower(trim($email));

        $user = User::query()->where('email', $email)->firstOrFail();

        $generated = $plainPassword === null || $plainPassword === '';

        if ($generated) {
            $plainPassword = Str::password(16);
        }

        $user->password = Hash::make($plainPassword);
        $user->remember_token = null;

        $madeAdmin = false;

        if ($makeAdmin && ! $user->is_admin) {
            $user->is_admin = true;
            $madeAdmin = true;
        }

        $user->save();

        return [
            'email' => $user->email,
            'plain_password' => $plainPassword,
            'generated' => $generated,
            'made_admin' => $madeAdmin,
        ];
    }
}