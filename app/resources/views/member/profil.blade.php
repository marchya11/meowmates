@extends('member.layout.main')
@section('title', 'Profil Saya')

@section('content')
<div class="wadah">
    <h2 class="judul">Profil Saya</h2>

    <div class="form-admin">
        <form action="{{ route('member.profil.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <label>Foto profil</label>
            <img src="{{ asset('storage/' . Auth::user()->image) }}" class="preview" id="preview" alt="Foto profil">
            <input type="file" name="image" id="image" accept="image/png,image/jpeg">

            <label for="nama">Nama</label>
            <input type="text" id="nama" name="nama" value="{{ old('nama', Auth::user()->nama) }}" required>

            <label for="alamat">Alamat</label>
            <input type="text" id="alamat" name="alamat" value="{{ old('alamat', Auth::user()->alamat) }}">

            <label for="no_hp">No. HP</label>
            <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp', Auth::user()->no_hp) }}">

            <label for="email">Email (tidak bisa diubah)</label>
            <input type="email" id="email" value="{{ Auth::user()->email }}" readonly>

            <div class="baris">
                <a href="{{ route('member.index') }}" class="tombol tombol-garis">← Kembali</a>
                <button type="submit" class="tombol">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Tampilkan pratinjau foto yang baru dipilih
    document.getElementById('image').addEventListener('change', function () {
        const file = this.files[0];
        if (file) {
            document.getElementById('preview').src = URL.createObjectURL(file);
        }
    });
</script>
@endpush