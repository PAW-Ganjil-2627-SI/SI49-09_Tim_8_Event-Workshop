<?php

namespace App\Http\Controllers;

use App\Models\Tiket;
use Illuminate\Http\Request;

class TiketController extends Controller
{
    // READ: tampilkan semua tiket
    public function index()
    {
        $semua = Tiket::all();
        return view('tiket.index', compact('semua'));
    }

    // tampilkan form tambah (form kosong)
    public function create()
    {
        $tiket = new Tiket();
        return view('tiket.form', compact('tiket'));
    }

    // CREATE: simpan tiket baru
    public function store(Request $request)
    {
        Tiket::create($this->ambilData($request));
        return redirect()->route('tiket.index');
    }

    // READ: tampilkan detail satu tiket
    public function show(Tiket $tiket)
    {
        return view('tiket.show', compact('tiket'));
    }

    // tampilkan form edit (berisi data lama)
    public function edit(Tiket $tiket)
    {
        return view('tiket.form', compact('tiket'));
    }

    // UPDATE: simpan perubahan
    public function update(Request $request, Tiket $tiket)
    {
        $tiket->update($this->ambilData($request));
        return redirect()->route('tiket.index');
    }

    // DELETE: hapus tiket
    public function destroy(Tiket $tiket)
    {
        $tiket->delete();
        return redirect()->route('tiket.index');
    }

    // BELI: peserta membeli tiket, kuota berkurang 1
    public function beli(Tiket $tiket)
    {
        // kalau kuota sudah habis, tolak
        if ($tiket->kuota < 1) {
            return redirect()->route('tiket.index')->with('gagal', 'Maaf, kuota tiket ' . $tiket->nama . ' sudah habis.');
        }

        // kurangi kuota 1 lalu simpan ke database
        $tiket->decrement('kuota');

        return redirect()->route('tiket.index')->with('sukses', 'Tiket ' . $tiket->nama . ' berhasil dibeli!');
    }

    // validasi isian form, lalu gabungkan checkbox benefit jadi satu teks
    private function ambilData(Request $request)
    {
        $data = $request->validate([
            'event' => 'required',
            'nama'  => 'required',
            'tipe'  => 'required',
            'harga' => 'required|integer|min:0',
            'kuota' => 'required|integer|min:1',
        ]);
        $data['benefit'] = implode(', ', $request->benefit ?? []);
        return $data;
    }
}