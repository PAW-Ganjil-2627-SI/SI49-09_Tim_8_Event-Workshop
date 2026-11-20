<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserRoleSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@tiket.test'],
            ['name' => 'Admin Tiket', 'password' => bcrypt('password'), 'role' => 'admin']
        );

        User::updateOrCreate(
            ['email' => 'peserta@tiket.test'],
            ['name' => 'Peserta', 'password' => bcrypt('password'), 'role' => 'peserta']
        );
    }
}