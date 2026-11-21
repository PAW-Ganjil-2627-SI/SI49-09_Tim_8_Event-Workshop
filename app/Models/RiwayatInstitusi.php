<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// model RiwayatInstitusi terhubung ke tabel "riwayat_institusis"
class RiwayatInstitusi extends Model
{
    protected $table = 'riwayat_institusis';

    protected $fillable = ['pembicara_id', 'institusi', 'jabatan', 'tahun'];

    // kebalikan relasi: riwayat ini milik satu pembicara
    public function pembicara()
    {
        return $this->belongsTo(Pembicara::class);
    }
}
