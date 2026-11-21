<?php

namespace Database\Seeders;

use App\Models\Pembicara;
use Illuminate\Database\Seeder;

// isi contoh data pembicara, sama seperti di prototype HTML
class PembicaraSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['Andi Pratama, Ph.D.', 'Artificial Intelligence', 'Dosen dan peneliti di bidang machine learning.',
                [['Telkom University', 'Dosen', '2018 - sekarang'], ['Institut Teknologi Bandung', 'Asisten Peneliti', '2014 - 2018']]],
            ['Rina Maharani, M.M.', 'Digital Marketing', 'Dosen dan peneliti di bidang marketing dan manajemen.',
                [['Telkom University', 'Dosen', '2018 - sekarang'], ['Universitas Indonesia', 'Asisten Peneliti', '2014 - 2018']]],
            ['Budi Santoso, M.T.', 'Cyber Security', 'Dosen keamanan.',
                [['Institut Teknologi Bandung', 'Dosen', '2019 - sekarang'], ['Telkom University', 'Dosen', '2018 - 2021']]],
            ['Dewi Lestari, S.T.', 'Pengembangan Web', 'Dosen pengembangan web dan aplikasi.',
                [['Telkom University', 'Dosen', '2022 - sekarang'], ['Institut Teknologi Bandung', 'Dosen', '2013 - 2020']]],
        ];

        foreach ($data as $d) {
            $pembicara = Pembicara::create([
                'nama'       => $d[0],
                'keahlian'   => $d[1],
                'profil'     => $d[2],
                'portofolio' => 'https://example.com',
            ]);
            foreach ($d[3] as $r) {
                $pembicara->riwayat()->create(['institusi' => $r[0], 'jabatan' => $r[1], 'tahun' => $r[2]]);
            }
        }
    }
}
