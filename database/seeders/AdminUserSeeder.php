<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (! $email || ! $password) {
            if (app()->environment('production')) {
                throw new \RuntimeException('Set ADMIN_EMAIL and ADMIN_PASSWORD before seeding the production admin account.');
            }

            return;
        }

        User::query()->updateOrCreate([
            'email' => $email,
        ], [
            'name' => env('ADMIN_NAME', 'Zyvora Admin'),
            'password' => Hash::make($password),
            'is_admin' => true,
        ]);
    }
}
