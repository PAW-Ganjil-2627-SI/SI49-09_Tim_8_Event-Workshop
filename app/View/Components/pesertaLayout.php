<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peserta & Biodata - Telkom University</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Arial', 'Helvetica', 'sans-serif'] },
                    colors: {
                        maroon: { 50: '#f9eef0', 100: '#f0d3d8', 600: '#8b1c2c', 700: '#74172a', 800: '#5e1222' }
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-neutral-200 text-neutral-900 font-sans antialiased min-h-screen">

    <!-- NAVBAR -->
    <header class="bg-maroon-600 text-white">
        <div class="max-w-6xl mx-auto px-6 h-14 flex items-center gap-8 text-base">
            <a href="{{ route('peserta.index') }}" class="hover:underline">Peserta</a>
            <span>Login sebagai: Admin Peserta (admin)</span>
            <a href="{{ url('/logout') }}" class="hover:underline">Logout</a>
        </div>
    </header>

    <!-- KONTEN -->
    <main class="max-w-5xl mx-auto px-4 py-8">
        <div class="bg-white p-6 sm:p-8 space-y-6">

            <h1 class="text-4xl font-bold text-maroon-600">Kelola Data Peserta</h1>

            <!-- NOTIFIKASI BERHASIL -->
            @if(session('success'))
                <div class="bg-green-50 border border-green-300 text-green-800 px-4 py-3 text-sm font-bold flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-green-600"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- ERROR VALIDASI -->
            @if($errors->any())
                <div class="bg-maroon-50 border border-maroon-100 text-maroon-700 px-4 py-3 text-sm">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @php
                $isEdit = isset($peserta);
            @endphp

            <!-- FORM TAMBAH / EDIT PESERTA -->
            <section class="border border-neutral-300">
                <div class="flex items-center justify-between bg-maroon-600 text-white px-5 py-3">
                    <h2 class="font-bold text-lg flex items-center gap-2">
                        <i class="fa-solid {{ $isEdit ? 'fa-user-pen' : 'fa-user-plus' }}"></i>
                        <span>{{ $isEdit ? 'Edit Data Peserta' : 'Tambah Peserta Baru' }}</span>
                    </h2>
                    <span class="text-[10px] font-bold bg-white text-maroon-700 px-2.5 py-1 tracking-wider uppercase">
                        {{ $isEdit ? 'UPDATE' : 'CREATE' }}
                    </span>
                </div>

                <form action="{{ isset($peserta) ? url('peserta/' . $peserta->id) : route('peserta.store') }}" method="POST" class="p-5 space-y-4 text-sm">
                    @csrf
                    @if(isset($peserta))
                        @method('PUT')
                    @endif

                    <!-- Nama Lengkap -->
                    <div>
                        <label class="block font-bold mb-1">Nama Lengkap <span class="text-maroon-600">*</span></label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-neutral-400"><i class="fa-solid fa-user"></i></span>
                            <input type="text" name="name" value="{{ old('name', $peserta->name ?? '') }}" required placeholder="Contoh: Budi Santoso" class="w-full pl-10 pr-3 py-2.5 border border-neutral-300 focus:outline-none focus:ring-2 focus:ring-maroon-600">
                        </div>
                    </div>

                    <!-- Asal Instansi -->
                    <div>
                        <label class="block font-bold mb-1">Asal Instansi / Kampus <span class="text-maroon-600">*</span></label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-neutral-400"><i class="fa-solid fa-building-columns"></i></span>
                            <input type="text" name="institution" value="{{ old('institution', $peserta->institution ?? '') }}" required placeholder="Contoh: Telkom University" class="w-full pl-10 pr-3 py-2.5 border border-neutral-300 focus:outline-none focus:ring-2 focus:ring-maroon-600">
                        </div>
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block font-bold mb-1">Email Aktif <span class="text-maroon-600">*</span></label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-neutral-400"><i class="fa-solid fa-envelope"></i></span>
                            <input type="email" name="email" value="{{ old('email', $peserta->email ?? '') }}" required placeholder="budi@example.com" class="w-full pl-10 pr-3 py-2.5 border border-neutral-300 focus:outline-none focus:ring-2 focus:ring-maroon-600">
                        </div>
                    </div>

                    <!-- WhatsApp -->
                    <div>
                        <label class="block font-bold mb-1">Nomor WhatsApp / Telp <span class="text-maroon-600">*</span></label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-neutral-400"><i class="fa-brands fa-whatsapp"></i></span>
                            <input type="tel" name="phone" value="{{ old('phone', $peserta->phone ?? '') }}" required placeholder="081234567890" class="w-full pl-10 pr-3 py-2.5 border border-neutral-300 focus:outline-none focus:ring-2 focus:ring-maroon-600">
                        </div>
                    </div>

                    <!-- Event -->
                    <div>
                        <label class="block font-bold mb-1">Event yang Diikuti <span class="text-maroon-600">*</span></label>
                        <select name="event_name" required class="w-full px-3 py-2.5 border border-neutral-300 bg-white focus:outline-none focus:ring-2 focus:ring-maroon-600">
                            <option value="">-- Pilih Event --</option>
                            <option value="Workshop Web Development" {{ (old('event_name', $peserta->event_name ?? '') == 'Workshop Web Development') ? 'selected' : '' }}>Workshop Web Development</option>
                            <option value="Seminar AI & Data Science" {{ (old('event_name', $peserta->event_name ?? '') == 'Seminar AI & Data Science') ? 'selected' : '' }}>Seminar AI & Data Science</option>
                            <option value="UI/UX Design Masterclass" {{ (old('event_name', $peserta->event_name ?? '') == 'UI/UX Design Masterclass') ? 'selected' : '' }}>UI/UX Design Masterclass</option>
                        </select>
                    </div>

                    <!-- Tombol -->
                    <div class="flex gap-3 pt-1">
                        <button type="submit" class="bg-maroon-600 hover:bg-maroon-800 text-white font-bold py-2.5 px-6 transition-colors">
                            <i class="fa-solid fa-floppy-disk mr-1"></i>
                            {{ $isEdit ? 'Perbarui Data' : 'Simpan Data' }}
                        </button>
                        @if($isEdit)
                            <a href="{{ route('peserta.index') }}" class="bg-neutral-500 hover:bg-neutral-600 text-white font-bold py-2.5 px-6 transition-colors">
                                <i class="fa-solid fa-xmark mr-1"></i> Batal
                            </a>
                        @endif
                    </div>
                </form>
            </section>

            <!-- TABEL DATA PESERTA -->
            <section class="space-y-3">
                <div>
                    <h2 class="font-bold text-xl text-maroon-600 flex items-center gap-2">
                        <i class="fa-solid fa-users"></i>
                        <span>Daftar Peserta Terdaftar</span>
                    </h2>
                    <p class="text-sm text-neutral-500">Kelola data pendaftar dan informasi kontak</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm border border-neutral-300 border-collapse">
                        <thead class="bg-maroon-600 text-white">
                            <tr>
                                <th class="px-3 py-2.5 border border-neutral-300">No</th>
                                <th class="px-3 py-2.5 border border-neutral-300">Nama & Email</th>
                                <th class="px-3 py-2.5 border border-neutral-300">Instansi</th>
                                <th class="px-3 py-2.5 border border-neutral-300">No. WhatsApp</th>
                                <th class="px-3 py-2.5 border border-neutral-300">Event</th>
                                <th class="px-3 py-2.5 border border-neutral-300">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-neutral-100">
                            @forelse($pesertas as $index => $row)
                                @php
                                    $isTelkom = stripos($row->institution, 'telkom') !== false;
                                @endphp
                                <tr class="hover:bg-neutral-200 transition-colors">
                                    <td class="px-3 py-2.5 border border-neutral-300">{{ $index + 1 }}</td>
                                    <td class="px-3 py-2.5 border border-neutral-300">
                                        <div class="font-bold">{{ $row->name }}</div>
                                        <div class="text-xs text-neutral-500">{{ $row->email }}</div>
                                    </td>
                                    <td class="px-3 py-2.5 border border-neutral-300">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold {{ $isTelkom ? 'bg-maroon-50 text-maroon-700 border border-maroon-100' : 'bg-neutral-200 text-neutral-700 border border-neutral-300' }}">
                                            {!! $isTelkom ? '<i class="fa-solid fa-building-columns text-[10px]"></i>' : '' !!}
                                            {{ $row->institution }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-2.5 border border-neutral-300">
                                        <a href="https://wa.me/{{ preg_replace('/^0/', '62', $row->phone) }}" target="_blank" class="hover:text-green-700 inline-flex items-center gap-1">
                                            <i class="fa-brands fa-whatsapp text-green-600"></i> {{ $row->phone }}
                                        </a>
                                    </td>
                                    <td class="px-3 py-2.5 border border-neutral-300">{{ $row->event_name }}</td>
                                    <td class="px-3 py-2.5 border border-neutral-300 whitespace-nowrap">
                                        <a href="{{ route('peserta.edit', $row->id) }}" class="text-maroon-600 underline hover:text-maroon-800">Edit</a>
                                        <span class="mx-1">|</span>
                                        <form action="{{ route('peserta.destroy', $row->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus peserta ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-maroon-600 underline hover:text-maroon-800">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-8 text-neutral-400">
                                        <i class="fa-solid fa-folder-open text-3xl mb-2 block"></i>
                                        Data peserta tidak ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

        </div>
    </main>

</body>

</html>