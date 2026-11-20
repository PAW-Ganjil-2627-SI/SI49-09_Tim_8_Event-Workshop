<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // dijalankan oleh: php artisan migrate:fresh --seed
    public function run(): void
    {
        // memanggil seeder semua modul
        $this->call([
            UserRoleSeeder::class,      // akun admin@tiket.test & peserta@tiket.test (password: password)

            // ===== anggota menambah 1 baris seeder modulnya di bawah ini =====
            // EventSeeder::class,      // Modul A
            // PembicaraSeeder::class,  // Modul B
            // PesertaSeeder::class,    // Modul D
        ]);

        // akun ketua (role admin)
        User::updateOrCreate(
            ['email' => 'hanarey@wadtubes.test'],
            ['name' => 'hana', 'password' => bcrypt('admin12345'), 'role' => 'admin']
        );
    }
}