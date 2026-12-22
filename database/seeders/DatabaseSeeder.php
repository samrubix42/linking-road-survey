<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the admin account from ADMIN_NAME / ADMIN_EMAIL / ADMIN_PASSWORD in .env.
     */
    public function run(): void
    {
        $email = strtolower((string) env('ADMIN_EMAIL', 'admin@techonika.com'));
        $password = (string) env('ADMIN_PASSWORD', '');

        if ($password === '') {
            $password = Str::password(14, symbols: false);
            $this->command?->warn("ADMIN_PASSWORD not set — generated admin password: {$password}");
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => (string) env('ADMIN_NAME', 'Techonika Admin'),
                'role' => UserRole::Admin,
                'is_active' => true,
                'password' => $password,
            ],
        );
    }
}
