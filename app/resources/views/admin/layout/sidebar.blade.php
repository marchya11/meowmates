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

    <div class="menu-judul">Laporan</div>
    <a href="{{ route('admin.export.kucing') }}" class="menu">Export Excel</a>

    <div class="menu-judul">Akun</div>
    <a href="{{ route('admin.profil') }}"
       class="menu {{ request()->is('admin/profil') ? 'aktif' : '' }}">Profil Saya</a>
    <a href="{{ route('admin.ganti-password') }}"
       class="menu {{ request()->is('admin/ganti-password') ? 'aktif' : '' }}">Ganti Password</a>
</div>