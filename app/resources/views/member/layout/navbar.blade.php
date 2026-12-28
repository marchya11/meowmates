<div class="navbar">
    <div class="wadah">
        <a href="{{ route('member.index') }}" class="logo">
            <img src="{{ asset('img/logo-meowing.png') }}" alt="Logo MeowMates" class="logo-gambar">
            MeowMates<span>.</span>
        </a>
        <a href="{{ route('member.index') }}#kucing">Cari kucing</a>
        <a href="{{ route('member.index') }}#cara">Cara adopsi</a>

        @auth
             @php $aktif = Auth::user()->totalPengajuanAktif(); @endphp
            <a href="{{ route('member.pengajuan.index') }}">
                Adopsi saya
                @if ($aktif > 0)
                    <span class="lencana">{{ $aktif }}</span>
                @endif
            </a>
            @php $notifBaru = Auth::user()->notifikasiBelumDibaca(); @endphp
            <a href="{{ route('member.notifikasi.index') }}">
                Notifikasi
                @if ($notifBaru > 0)
                    <span class="lencana">{{ $notifBaru }}</span>
                @endif
            </a>
            <div class="dropdown">
                <a href="#">
                    <b>{{ Auth::user()->nama }}</b>
                    <img src="{{ asset('storage/' . Auth::user()->image) }}" class="avatar" alt="Avatar">
                </a>
                <div class="dropdown-isi">
                    <a href="{{ route('member.profil') }}">Profil Saya</a>
                    <a href="{{ route('member.ganti-password') }}">Ganti Password</a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit">Keluar</button>
                    </form>
                </div>
            </div>
        @else
            <a href="#" class="tombol tombol-garis" onclick="bukaModal('modalLogin'); return false;">Masuk / Daftar</a>
        @endauth
    </div>
</div>