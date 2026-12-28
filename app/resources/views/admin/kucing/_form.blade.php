<form action="{{ $aksi }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if ($method === 'PUT')
        @method('PUT')
    @endif

    <label>Foto</label>
    <img src="{{ $kucing->foto ? asset('img/kucing/' . $kucing->foto) : '' }}"
         class="preview-kucing" id="preview" alt="Foto kucing"
         style="{{ $kucing->foto ? '' : 'display:none' }}">
    <input type="file" name="foto" id="foto" accept="image/png,image/jpeg">

    <div class="dua-kolom">
        <div>
            <label for="nama">Nama</label>
            <input type="text" id="nama" name="nama" value="{{ old('nama', $kucing->nama) }}" required>
        </div>
        <div>
            <label for="jenis_kelamin">Jenis kelamin</label>
            <select id="jenis_kelamin" name="jenis_kelamin" required>
                <option value="Jantan" {{ old('jenis_kelamin', $kucing->jenis_kelamin) == 'Jantan' ? 'selected' : '' }}>Jantan</option>
                <option value="Betina" {{ old('jenis_kelamin', $kucing->jenis_kelamin) == 'Betina' ? 'selected' : '' }}>Betina</option>
            </select>
        </div>
        <div>
            <label for="usia">Perkiraan usia</label>
            <input type="text" id="usia" name="usia" placeholder="contoh: ± 8 bulan" value="{{ old('usia', $kucing->usia) }}" required>
        </div>
        <div>
            <label for="warna_bulu">Warna bulu</label>
            <input type="text" id="warna_bulu" name="warna_bulu" value="{{ old('warna_bulu', $kucing->warna_bulu) }}" required>
        </div>
        <div>
            <label for="lokasi">Lokasi penyelamatan</label>
            <input type="text" id="lokasi" name="lokasi" value="{{ old('lokasi', $kucing->lokasi) }}" required>
        </div>
        <div>
            <label for="status">Status</label>
            <select id="status" name="status" required>
                <option value="siap" {{ old('status', $kucing->status ?: 'siap') == 'siap' ? 'selected' : '' }}>Siap diadopsi</option>
                <option value="dipesan" {{ old('status', $kucing->status) == 'dipesan' ? 'selected' : '' }}>Dipesan (menunggu serah terima)</option>
                <option value="diadopsi" {{ old('status', $kucing->status) == 'diadopsi' ? 'selected' : '' }}>Sudah diadopsi</option>
            </select>
        </div>
        <div>
            <label for="kondisi">Kondisi</label>
            <select id="kondisi" name="kondisi" required>
                <option value="sehat" {{ old('kondisi', $kucing->kondisi ?: 'sehat') == 'sehat' ? 'selected' : '' }}>Sehat</option>
                <option value="pemeriksaan" {{ old('kondisi', $kucing->kondisi) == 'pemeriksaan' ? 'selected' : '' }}>Dalam pemeriksaan</option>
            </select>
        </div>
    </div>

    <label for="kesehatan">Kondisi kesehatan</label>
    <input type="text" id="kesehatan" name="kesehatan" placeholder="contoh: Sehat, sudah vaksin" value="{{ old('kesehatan', $kucing->kesehatan) }}" required>

    <label for="catatan_pemeriksaan">Catatan pemeriksaan (isi jika kucing sedang diperiksa, misalnya sakit)</label>
    <input type="text" id="catatan_pemeriksaan" name="catatan_pemeriksaan" placeholder="contoh: Flu, sedang dirawat di klinik" value="{{ old('catatan_pemeriksaan', $kucing->catatan_pemeriksaan) }}">

    <label for="karakter">Karakter</label>
    <input type="text" id="karakter" name="karakter" placeholder="contoh: Aktif dan manja" value="{{ old('karakter', $kucing->karakter) }}" required>

    <label for="cerita">Cerita penyelamatan</label>
    <textarea id="cerita" name="cerita" rows="4" required>{{ old('cerita', $kucing->cerita) }}</textarea>

    <div class="baris">
        <a href="{{ route('admin.master.kucing.index') }}" class="tombol tombol-garis">← Kembali</a>
        <button type="submit" class="tombol">{{ $tombol }}</button>
    </div>
</form>

@push('scripts')
<script>
    document.getElementById('foto').addEventListener('change', function () {
        const file = this.files[0];
        if (file) {
            const img = document.getElementById('preview');
            img.src = URL.createObjectURL(file);
            img.style.display = 'block';
        }
    });
</script>
@endpush