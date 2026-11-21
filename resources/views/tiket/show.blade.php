<!DOCTYPE html>
<html>
<head>
    <title>Detail Tiket</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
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
    <h1>Detail Tiket</h1>

    <table>
        <tr><th width="25%">Event</th><td>{{ $tiket->event }}</td></tr>
        <tr><th>Nama Tiket</th><td>{{ $tiket->nama }}</td></tr>
        <tr><th>Tipe Tiket</th><td>{{ $tiket->tipe }}</td></tr>
        <tr><th>Harga</th><td>Rp {{ number_format($tiket->harga, 0, ',', '.') }}</td></tr>
        <tr><th>Kuota</th><td>{{ $tiket->kuota }}</td></tr>
        <tr><th>Benefit</th><td>{{ $tiket->benefit }}</td></tr>
    </table>

    <br>
    {{-- tombol Edit & Hapus hanya untuk admin --}}
    @if (Auth::user()->role == 'admin')
    <a class="tombol" href="{{ route('tiket.edit', $tiket->id) }}">Edit</a>

    <form method="POST" action="{{ route('tiket.destroy', $tiket->id) }}" style="display:inline"
          onsubmit="return confirm('Hapus tiket ini?')">
        @csrf
        @method('DELETE')
        <button class="tombol" type="submit">Hapus</button>
    </form>
    @endif

    <a class="tombol tombol-abu" href="{{ route('tiket.index') }}">Kembali</a>
</div>

</body>
</html>
