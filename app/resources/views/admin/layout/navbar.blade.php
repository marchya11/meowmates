<div class="admin-top">
    <a href="{{ route('member.index') }}" target="_blank">Lihat situs ↗</a>
    <a href="{{ route('admin.profil') }}">
        <b>{{ Auth::user()->nama }}</b>
        <img src="{{ asset('storage/' . Auth::user()->image) }}" class="avatar" alt="Avatar">
    </a>
    <a href="{{ route('admin.ganti-password') }}">Ganti Password</a>
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="tombol tombol-garis">Keluar</button>
    </form>
</div>