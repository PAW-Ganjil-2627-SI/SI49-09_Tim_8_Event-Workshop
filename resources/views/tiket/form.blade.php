<!DOCTYPE html>
<html>
<head>
    <title>Form Tiket</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="menu">
    <a href="{{ route('tiket.index') }}">Tiket</a>
</div>

<div class="isi">
    {{-- kalau tiket sudah ada di database berarti edit, kalau belum berarti tambah --}}
    <h1>{{ $tiket->exists ? 'Edit Tiket' : 'Tambah Tiket' }}</h1>

    {{-- pesan error validasi --}}
    @foreach ($errors->all() as $error)
        <p style="color:#8b1a2b">{{ $error }}</p>
    @endforeach

    <form method="POST" action="{{ $tiket->exists ? route('tiket.update', $tiket->id) : route('tiket.store') }}">
        @csrf
        @if ($tiket->exists)
            @method('PUT')
        @endif

        Event<br>
        <select name="event">
            @foreach (['Workshop Laravel untuk Pemula', 'Seminar Karier Dunia IT', 'Workshop UI/UX Design'] as $p)
                <option {{ old('event', $tiket->event) == $p ? 'selected' : '' }}>{{ $p }}</option>
            @endforeach
        </select><br>

        Nama Tiket<br>
        <select name="nama">
            @foreach (['Umum', 'Mahasiswa', 'Mahasiswa Telkom'] as $p)
                <option {{ old('nama', $tiket->nama) == $p ? 'selected' : '' }}>{{ $p }}</option>
            @endforeach
        </select><br>

        Tipe Tiket<br>
        <select name="tipe">
            @foreach (['Early Bird', 'Reguler', 'VIP'] as $p)
                <option {{ old('tipe', $tiket->tipe) == $p ? 'selected' : '' }}>{{ $p }}</option>
            @endforeach
        </select><br>

        Harga (Rp)<br>
        <input type="number" name="harga" value="{{ old('harga', $tiket->harga) }}" required><br>

        Kuota<br>
        <input type="number" name="kuota" value="{{ old('kuota', $tiket->kuota) }}" min="1" required><br>

        Benefit<br>
        @foreach (['Sertifikat digital', 'Materi presentasi', 'Akses semua sesi workshop', 'Snack', 'Makan siang', 'Merchandise'] as $b)
            <label><input type="checkbox" name="benefit[]" value="{{ $b }}" style="width:auto"
                {{ str_contains($tiket->benefit ?? '', $b) ? 'checked' : '' }}> {{ $b }}</label><br>
        @endforeach
        <br>

        <button class="tombol" type="submit">Simpan</button>
        <a class="tombol tombol-abu" href="{{ route('tiket.index') }}">Batal</a>
    </form>
</div>

</body>
</html>
