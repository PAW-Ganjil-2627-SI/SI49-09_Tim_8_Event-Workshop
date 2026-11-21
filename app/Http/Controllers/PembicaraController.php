<?php

namespace App\Http\Controllers;

use App\Models\Pembicara;
use Illuminate\Http\Request;

class PembicaraController extends Controller
{
    // READ: tampilkan semua pembicara
    public function index()
    {
        $semua = Pembicara::all();
        return view('pembicara.index', compact('semua'));
    }

    // tampilkan form tambah (form kosong)
    public function create()
    {
        $pembicara = new Pembicara();
        return view('pembicara.form', compact('pembicara'));
    }

    // CREATE: simpan pembicara baru beserta riwayatnya
    public function store(Request $request)
    {
        $pembicara = Pembicara::create($this->ambilData($request));
        $this->simpanRiwayat($request, $pembicara);
        return redirect()->route('pembicara.index');
    }

    // READ: tampilkan detail satu pembicara
    public function show(Pembicara $pembicara)
    {
        return view('pembicara.show', compact('pembicara'));
    }

    // tampilkan form edit (berisi data lama)
    public function edit(Pembicara $pembicara)
    {
        return view('pembicara.form', compact('pembicara'));
    }

    // UPDATE: simpan perubahan
    public function update(Request $request, Pembicara $pembicara)
    {
        $pembicara->update($this->ambilData($request));
        $this->simpanRiwayat($request, $pembicara);
        return redirect()->route('pembicara.show', $pembicara->id);
    }

    // DELETE: hapus pembicara (riwayatnya ikut terhapus karena cascade)
    public function destroy(Pembicara $pembicara)
    {
        $pembicara->delete();
        return redirect()->route('pembicara.index');
    }

    // validasi isian form
    private function ambilData(Request $request)
    {
        return $request->validate([
            'nama'       => 'required|max:255',
            'keahlian'   => 'required|max:255',
            'profil'     => 'nullable',
            'portofolio' => 'nullable|url',
        ]);
    }

    // hapus riwayat lama, lalu simpan ulang baris riwayat yang institusinya diisi
    private function simpanRiwayat(Request $request, Pembicara $pembicara)
    {
        $pembicara->riwayat()->delete();
        foreach ($request->riwayat ?? [] as $r) {
            if (!empty($r['institusi'])) {
                $pembicara->riwayat()->create([
                    'institusi' => $r['institusi'],
                    'jabatan'   => $r['jabatan'] ?? null,
                    'tahun'     => $r['tahun'] ?? null,
                ]);
            }
        }
    }
}
