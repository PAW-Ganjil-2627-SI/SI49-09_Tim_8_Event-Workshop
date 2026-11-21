@extends('pembicara.layout')

@section('judul', 'Detail Pembicara')

@section('isi')
<h1>Detail Pembicara</h1>

<table>
    <tr><th width="25%">Nama</th><td>{{ $pembicara->nama }}</td></tr>
    <tr><th>Bidang Keahlian</th><td>{{ $pembicara->keahlian }}</td></tr>
    <tr><th>Profil</th><td>{{ $pembicara->profil ?? '-' }}</td></tr>
    <tr>
        <th>Portofolio</th>
        <td>
            @if ($pembicara->portofolio)
                <a href="{{ $pembicara->portofolio }}" target="_blank">{{ $pembicara->portofolio }}</a>
            @else
                -
            @endif
        </td>
    </tr>
</table>

<h3>Riwayat Institusi</h3>
<table>
    <tr>
        <th>No</th>
        <th>Institusi</th>
        <th>Jabatan</th>
        <th>Tahun</th>
    </tr>
    @forelse ($pembicara->riwayat as $r)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $r->institusi }}</td>
        <td>{{ $r->jabatan }}</td>
        <td>{{ $r->tahun }}</td>
    </tr>
    @empty
    <tr><td colspan="4">Belum ada riwayat institusi.</td></tr>
    @endforelse
</table>

<br>
{{-- Edit dan Hapus hanya untuk admin --}}
@if (auth()->user()->role === 'admin')
<a class="tombol" href="{{ route('pembicara.edit', $pembicara->id) }}">Edit</a>

<form method="POST" action="{{ route('pembicara.destroy', $pembicara->id) }}" style="display:inline"
      onsubmit="return confirm('Hapus pembicara ini?')">
    @csrf
    @method('DELETE')
    <button class="tombol" type="submit">Hapus</button>
</form>
@endif

<a class="tombol tombol-abu" href="{{ route('pembicara.index') }}">Kembali</a>
@endsection
