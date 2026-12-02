<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::factory()->create([
            'name' => 'TSM Admin',
            'email' => 'admin@triplestepmadness.test',
            'is_admin' => true,
        ]);

        $this->call(TsmAgendaSeeder::class);
    }
}