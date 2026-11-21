<!DOCTYPE html>
<html>
<head>
    <title>Form Tiket</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        /* form dibagi 2 kolom: kiri data tiket, kanan benefit */
        .form-2kolom {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }
        .form-2kolom label.judul {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .form-2kolom input[type=number],
        .form-2kolom select {
            width: 100%;
            max-width: 100%;
            padding: 10px;
            margin-bottom: 16px;
            box-sizing: border-box;
            font-size: 15px;
        }
        /* kotak benefit di kolom kanan */
        .kotak-benefit {
            border: 1px solid #aaaaaa;
            background-color: #f9f9f9;
            padding: 15px 20px;
        }
        .kotak-benefit label {
            display: block;
            padding: 8px 0;
            border-bottom: 1px solid #e5e5e5;
            cursor: pointer;
        }
        .kotak-benefit label:last-child { border-bottom: none; }
        .kotak-benefit input { width: auto; margin: 0 8px 0 0; accent-color: #8b1a2b; }
        .deret-tombol { margin-top: 25px; border-top: 1px solid #e5e5e5; padding-top: 20px; }
        /* di layar kecil (HP) kembali jadi 1 kolom */
        @media (max-width: 700px) {
            .form-2kolom { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

{{-- menu atas: link modul di kiri, info login + Logout di kanan --}}
<div class="menu" style="display:flex; align-items:center; justify-content:space-between;">
    <div style="display:flex; align-items:center; gap:25px;">
        {{-- link tiap modul, hanya muncul kalau route modulnya sudah ada --}}
        @if (Route::has('events.index'))
            <a href="{{ route('events.index') }}">Event</a>
        @elseif (Route::has('event.index'))
            <a href="{{ route('event.index') }}">Event</a>
        @endif
        @if (Route::has('pembicara.index'))
            <a href="{{ route('pembicara.index') }}">Pembicara</a>
        @endif
        <a href="{{ route('tiket.index') }}">Tiket</a>
        @if (Route::has('peserta.index'))
            <a href="{{ route('peserta.index') }}">Peserta</a>
        @endif
    </div>

    <div style="display:flex; align-items:center; gap:20px;">
        <span style="color:white">Login sebagai: {{ Auth::user()->name }} ({{ Auth::user()->role }})</span>
        @if (Route::has('logout'))
            <form method="POST" action="{{ route('logout') }}" style="margin:0">
                @csrf
                <button type="submit" style="background:white;color:#8b1a2b;border:none;padding:6px 14px;cursor:pointer;font-size:15px;font-weight:bold;border-radius:4px">Logout</button>
            </form>
        @endif
    </div>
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

        <div class="form-2kolom">

            {{-- ===== KOLOM KIRI: data tiket ===== --}}
            <div>
                <label class="judul">Event</label>
                <select name="event">
                    @foreach (['Workshop Laravel untuk Pemula', 'Seminar Karier Dunia IT', 'Workshop UI/UX Design'] as $p)
                        <option {{ old('event', $tiket->event) == $p ? 'selected' : '' }}>{{ $p }}</option>
                    @endforeach
                </select>

                <label class="judul">Nama Tiket</label>
                <select name="nama">
                    @foreach (['Umum', 'Mahasiswa', 'Mahasiswa Telkom'] as $p)
                        <option {{ old('nama', $tiket->nama) == $p ? 'selected' : '' }}>{{ $p }}</option>
                    @endforeach
                </select>

                <label class="judul">Tipe Tiket</label>
                <select name="tipe">
                    @foreach (['Early Bird', 'Reguler', 'VIP'] as $p)
                        <option {{ old('tipe', $tiket->tipe) == $p ? 'selected' : '' }}>{{ $p }}</option>
                    @endforeach
                </select>

                <label class="judul">Harga (Rp)</label>
                <input type="number" name="harga" value="{{ old('harga', $tiket->harga) }}" placeholder="Contoh: 50000" required>

                <label class="judul">Kuota</label>
                <input type="number" name="kuota" value="{{ old('kuota', $tiket->kuota) }}" min="1" placeholder="Contoh: 100" required>
            </div>

            {{-- ===== KOLOM KANAN: benefit ===== --}}
            <div>
                <label class="judul">Benefit</label>
                <div class="kotak-benefit">
                    @foreach (['Sertifikat digital', 'Materi presentasi', 'Akses semua sesi workshop', 'Snack', 'Makan siang', 'Merchandise'] as $b)
                        <label>
                            <input type="checkbox" name="benefit[]" value="{{ $b }}"
                                {{ str_contains($tiket->benefit ?? '', $b) ? 'checked' : '' }}>
                            {{ $b }}
                        </label>
                    @endforeach
                </div>
            </div>

        </div>

        <div class="deret-tombol">
            <button class="tombol" type="submit">Simpan</button>
            <a class="tombol tombol-abu" href="{{ route('tiket.index') }}">Batal</a>
        </div>
    </form>
</div>

</body>
</html>
