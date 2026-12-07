<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('auth.bootstrap_admin.email');
        $password = config('auth.bootstrap_admin.password');

        if (!is_string($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)
            || !is_string($password) || strlen($password) < 16) {
            return;
        }

        User::firstOrCreate(['email' => $email], [
            'name' => 'Super Admin',
            'password' => Hash::make($password),
            'role' => 'super_admin',
            'is_active' => true,
            'is_deletable' => false,
            'admin_level' => 'super',
        ]);
    }
}
