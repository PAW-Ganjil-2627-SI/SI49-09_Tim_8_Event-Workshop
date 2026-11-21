<?php

use App\Http\Controllers\PembicaraController;
use Illuminate\Support\Facades\Route;

// khusus admin: tambah, edit, hapus (harus ditulis di atas)
Route::resource('pembicara', PembicaraController::class)
    ->parameters(['pembicara' => 'pembicara'])
    ->except(['index', 'show'])
    ->middleware(['ceklogin', 'role:admin']);

// admin & peserta: lihat daftar dan detail pembicara
Route::resource('pembicara', PembicaraController::class)
    ->parameters(['pembicara' => 'pembicara'])
    ->only(['index', 'show'])
    ->middleware('ceklogin');
