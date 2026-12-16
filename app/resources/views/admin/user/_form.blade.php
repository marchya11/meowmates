<form action="{{ $aksi }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if ($method === 'PUT')
        @method('PUT')
    @endif

    <label>Foto profil</label>
    <img src="{{ $user->image ? asset('storage/' . $user->image) : '' }}"
         class="preview" id="preview" alt="Foto profil"
         style="{{ $user->image ? '' : 'display:none' }}">
    <input type="file" name="image" id="image" accept="image/png,image/jpeg">

    <label for="nama">Nama</label>
    <input type="text" id="nama" name="nama" value="{{ old('nama', $user->nama) }}" required>

    <label for="email">Email{{ $user->exists ? ' (tidak bisa diubah)' : '' }}</label>
    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
           {{ $user->exists ? 'readonly' : 'required' }}>

    <label for="no_hp">No. HP</label>
    <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}">

    <label for="alamat">Alamat</label>
    <input type="text" id="alamat" name="alamat" value="{{ old('alamat', $user->alamat) }}">

    <label for="role_id">Role</label>
    <select id="role_id" name="role_id" required>
        <option value="1" {{ old('role_id', $user->role_id) == 1 ? 'selected' : '' }}>Administrator</option>
        <option value="2" {{ old('role_id', $user->role_id ?: 2) == 2 ? 'selected' : '' }}>Adopter</option>
    </select>

    <label for="is_active">Status akun</label>
    <select id="is_active" name="is_active" required>
        <option value="1" {{ old('is_active', $user->is_active ?? 1) == 1 ? 'selected' : '' }}>Aktif</option>
        <option value="0" {{ old('is_active', $user->is_active ?? 1) == 0 ? 'selected' : '' }}>Tidak aktif</option>
    </select>

    @if ($user->exists && $user->id == Auth::id())
        <p class="catatan">Ini akunmu sendiri, role dan status tidak bisa diubah.</p>
    @endif

    @unless ($user->exists)
        <p class="catatan">Password awal user baru adalah: <b>password</b></p>
    @endunless

    <div class="baris">
        <a href="{{ route('admin.master.user.index') }}" class="tombol tombol-garis">← Kembali</a>
        <button type="submit" class="tombol">{{ $tombol }}</button>
    </div>
</form>

@push('scripts')
<script>
    // Pratinjau foto yang baru dipilih
    document.getElementById('image').addEventListener('change', function () {
        const file = this.files[0];
        if (file) {
            const img = document.getElementById('preview');
            img.src = URL.createObjectURL(file);
            img.style.display = 'block';
        }
    });
</script>
@endpush