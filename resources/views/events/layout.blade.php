
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Manajemen Event') - Telkom University</title>

    <link rel="stylesheet" href="{{ asset('css/event.css') }}">
</head>
<body>

    <div class="menu">
        <div class="merek">
            Telkom University
            <small>Manajemen Event</small>
        </div>

        <a href="{{ route('events.index') }}">Event</a>
    </div>

    <div class="isi">
        @if (session('success'))
            <div class="pesan">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </div>

    <div class="footer">
        Telkom University
    </div>

</body>
</html>
