<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Creates (or resets) the owner account from environment variables.
 * Passwords are never stored in the code.
 */
class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('app.super_admin.email');
        $password = config('app.super_admin.password');

        if (!$email || !$password) {
            $this->command?->warn('SUPER_ADMIN_EMAIL / SUPER_ADMIN_PASSWORD not set; admin account left unchanged.');
            return;
        }

        User::updateOrCreate(['email' => strtolower($email)], [
            'name' => User::where('email', strtolower($email))->value('name') ?? 'Store Owner',
            'password' => $password, // hashed by the model cast
            'role' => 'super_admin',
            'admin_level' => 'super',
            'is_active' => true,
            'is_deletable' => false,
        ]);
    }
}
