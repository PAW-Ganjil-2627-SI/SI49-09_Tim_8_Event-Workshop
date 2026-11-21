@extends('pembicara.layout')

{{-- kalau pembicara sudah ada di database berarti edit, kalau belum berarti tambah --}}
@section('judul', $pembicara->exists ? 'Edit Pembicara' : 'Tambah Pembicara')

@section('isi')
<h1>{{ $pembicara->exists ? 'Edit Pembicara' : 'Tambah Pembicara' }}</h1>

{{-- pesan error validasi --}}
@foreach ($errors->all() as $error)
    <p class="error">{{ $error }}</p>
@endforeach

<form method="POST" action="{{ $pembicara->exists ? route('pembicara.update', $pembicara->id) : route('pembicara.store') }}">
    @csrf
    @if ($pembicara->exists)
        @method('PUT')
    @endif

    Nama Pembicara<br>
    <input type="text" name="nama" value="{{ old('nama', $pembicara->nama) }}" required><br>

    Bidang Keahlian<br>
    <input type="text" name="keahlian" value="{{ old('keahlian', $pembicara->keahlian) }}" required><br>

    Profil Singkat<br>
    <textarea name="profil" rows="4">{{ old('profil', $pembicara->profil) }}</textarea><br>

    Tautan Portofolio<br>
    <input type="url" name="portofolio" value="{{ old('portofolio', $pembicara->portofolio) }}" placeholder="https://..."><br>

    <h3>Riwayat Institusi</h3>
    {{-- 3 baris isian, baris yang institusinya kosong tidak disimpan --}}
    @for ($i = 0; $i < 3; $i++)
        @php $r = $pembicara->riwayat[$i] ?? null; @endphp
        <div class="riwayat">
            <input type="text" name="riwayat[{{ $i }}][institusi]" placeholder="Institusi"
                   value="{{ old("riwayat.$i.institusi", $r->institusi ?? '') }}">
            <input type="text" name="riwayat[{{ $i }}][jabatan]" placeholder="Jabatan"
                   value="{{ old("riwayat.$i.jabatan", $r->jabatan ?? '') }}">
            <input type="text" name="riwayat[{{ $i }}][tahun]" placeholder="Tahun (mis. 2018 - sekarang)"
                   value="{{ old("riwayat.$i.tahun", $r->tahun ?? '') }}">
        </div>
    @endfor
    <br>

    <button class="tombol" type="submit">{{ $pembicara->exists ? 'Update' : 'Simpan' }}</button>
    <a class="tombol tombol-abu" href="{{ $pembicara->exists ? route('pembicara.show', $pembicara->id) : route('pembicara.index') }}">Batal</a>
</form>
@endsection
