<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MeowMates Admin | @yield('title')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}">
</head>
<body>
<div class="admin-body">

    @include('admin.layout.sidebar')

    <div class="admin-main">
        @include('admin.layout.navbar')

        <div class="admin-content">
            @include('admin.layout.header')

            @if (session('success'))
                <div class="notif sukses">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="notif gagal">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="notif gagal">{{ $errors->first() }}</div>
            @endif

            @yield('content')
        </div>

        @include('admin.layout.footer')
    </div>

</div>
@stack('scripts')
</body>
</html>