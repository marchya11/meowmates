<div class="sidebar">
    <a href="{{ route('admin.dashboard') }}" class="brand">
      <img src="{{ asset('img/logo-meowing.png') }}" alt="Logo MeowMates" class="logo-gambar">
         MeowMates<span>.</span>
   </a>

    <a href="{{ route('admin.dashboard') }}"
       class="menu {{ request()->is('admin/dashboard') ? 'aktif' : '' }}">Dashboard</a>

    <div class="menu-judul">Data Master</div>
    <a href="{{ route('admin.master.kucing.index') }}"
       class="menu {{ request()->is('admin/master/kucing*') ? 'aktif' : '' }}">Kucing</a>
    <a href="{{ route('admin.master.user.index') }}"
       class="menu {{ request()->is('admin/master/user*') ? 'aktif' : '' }}">User</a>

    <div class="menu-judul">Transaksi</div>
    <a href="{{ route('admin.pengajuan.index') }}"
       class="menu {{ request()->is('admin/pengajuan*') ? 'aktif' : '' }}">Pengajuan Adopsi</a>

    @php
        $kabarBaru = \App\Models\KabarKucing::whereNull('balasan_admin')->count();
        $notifBaru = Auth::user()->notifikasiBelumDibaca();
    @endphp
    <a href="{{ route('admin.kabar.index') }}"
       class="menu {{ request()->is('admin/kabar*') ? 'aktif' : '' }}">Kabar Kucing
        @if ($kabarBaru > 0)<span class="lencana">{{ $kabarBaru }}</span>@endif
    </a>

    <div class="menu-judul">Laporan</div>
    <a href="{{ route('admin.laporan.index') }}"
       class="menu {{ request()->is('admin/laporan*') ? 'aktif' : '' }}">Laporan Bulanan</a>
    <a href="{{ route('admin.export.kucing') }}" class="menu">Export Excel</a>

    <div class="menu-judul">Notifikasi</div>
    <a href="{{ route('admin.notifikasi.index') }}"
       class="menu {{ request()->is('admin/notifikasi*') ? 'aktif' : '' }}">Notifikasi
        @if ($notifBaru > 0)<span class="lencana">{{ $notifBaru }}</span>@endif
    </a>

    <div class="menu-judul">Akun</div>
    <a href="{{ route('admin.profil') }}"
       class="menu {{ request()->is('admin/profil') ? 'aktif' : '' }}">Profil Saya</a>
    <a href="{{ route('admin.ganti-password') }}"
       class="menu {{ request()->is('admin/ganti-password') ? 'aktif' : '' }}">Ganti Password</a>
</div>