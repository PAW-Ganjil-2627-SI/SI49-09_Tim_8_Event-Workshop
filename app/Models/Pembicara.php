<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// model Pembicara terhubung ke tabel "pembicaras"
class Pembicara extends Model
{
    protected $table = 'pembicaras';

    // kolom yang boleh diisi dari form
    protected $fillable = ['nama', 'keahlian', 'profil', 'portofolio'];

    // relasi one-to-many: satu pembicara punya banyak riwayat institusi
    public function riwayat()
    {
        return $this->hasMany(RiwayatInstitusi::class);
    }
}
