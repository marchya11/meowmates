@extends('admin.layout.main')
@section('title', 'Ganti Password')

@section('content')
<div class="form-admin">
    <form action="{{ route('admin.ganti-password.update') }}" method="POST">
        @csrf
        @method('PUT')

        <label for="password_saat_ini">Password saat ini</label>
        <input type="password" id="password_saat_ini" name="password_saat_ini" required>

        <label for="password_baru">Password baru (minimal 8 karakter)</label>
        <input type="password" id="password_baru" name="password_baru" required>

        <label for="konfirmasi_password">Ulangi password baru</label>
        <input type="password" id="konfirmasi_password" name="konfirmasi_password" required>

        <div class="baris">
            <a href="{{ route('admin.dashboard') }}" class="tombol tombol-garis">← Kembali</a>
            <button type="submit" class="tombol">Ubah Password</button>
        </div>
    </form>
</div>
@endsection