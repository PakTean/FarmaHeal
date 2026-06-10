<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@farmaheal.com',
            'password' => bcrypt('password'),
            'is_admin' => true,
        ]);

        User::create([
            'name' => 'User Demo',
            'email' => 'user@farmaheal.com',
            'password' => bcrypt('password'),
            'is_admin' => false,
        ]);
    }
}
