<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Akun admin untuk demo lokal. Ganti password sebelum aplikasi di-hosting.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin Paspor Ulos',
            'email' => 'admin@pasporulos.test',
            'password' => 'password',
            'role' => 'admin',
        ]);
    }
}
