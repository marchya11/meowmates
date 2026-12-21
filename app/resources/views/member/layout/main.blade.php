<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MeowMates | @yield('title')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}">
</head>
<body>

    @include('member.layout.navbar')

    <div class="wadah" id="area-notif">
        @if (session('success'))
            <div class="notif sukses">{{ session('success') }}</div>
        @endif
                @if ($errors->any())
            <div class="notif gagal">
                @foreach ($errors->all() as $pesan)
                    {{ $pesan }}<br>
                @endforeach
            </div>
        @endifiv class="notif gagal">{{ session('error') }}</div>
        @endif
        @if (session('info'))
            <div class="notif info-notif">{{ session('info') }}</div>
        @endif
        @if ($errors->any())
        <div class="notif gagal">{{ $errors->first() }}</div>
        @endif
    </div>

    @yield('content')

    @include('member.layout.footer')

    <script>
        const APP_URL = {!! json_encode(url('/')) !!};

        function bukaModal(id) { document.getElementById(id).classList.add('tampil'); }
        function tutupModal(id) { document.getElementById(id).classList.remove('tampil'); }
        function gantiModal(dari, ke) { tutupModal(dari); bukaModal(ke); }

        function tampilNotif(teks, jenis) {
            const kotak = document.createElement('div');
            kotak.className = 'notif ' + jenis;
            kotak.textContent = teks;
            document.getElementById('area-notif').appendChild(kotak);
        }
    </script>
    @stack('scripts')
</body>
</html>