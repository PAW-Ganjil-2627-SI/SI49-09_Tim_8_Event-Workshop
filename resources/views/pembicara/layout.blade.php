<!DOCTYPE html>
<html>
<head>
    <title>@yield('judul')</title>
    <link rel="stylesheet" href="{{ asset('css/pembicara.css') }}">
</head>
<body>

{{-- menu bersama semua modul (file: resources/views/menu-modul.blade.php) --}}
@include('menu-modul')

<div class="isi">
    @yield('isi')
</div>

</body>
</html>
