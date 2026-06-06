<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production') && ! env('ADMIN_PASSWORD')) {
            throw new \RuntimeException('Set ADMIN_PASSWORD before seeding the production admin account.');
        }

        User::query()->updateOrCreate([
            'email' => env('ADMIN_EMAIL', 'admin@zyvora.test'),
        ], [
            'name' => env('ADMIN_NAME', 'Zyvora Admin'),
            'password' => Hash::make(env('ADMIN_PASSWORD', 'Admin12345')),
            'is_admin' => true,
        ]);
    }
}
