@extends('member.layout.main')
@section('title', 'Ajukan Adopsi')

@section('content')
<div class="wadah">
    <h2 class="judul">Ajukan Adopsi</h2>

    <div class="form-admin">
        <div class="ringkas-kucing">
            @if ($kucing->foto)
                <img src="{{ asset('img/kucing/' . $kucing->foto) }}" alt="{{ $kucing->nama }}">
            @else
                <div class="tanpa-foto-kecil"></div>
            @endif
            <div>
                <h3>{{ $kucing->nama }}</h3>
                <p>{{ $kucing->jenis_kelamin }} · {{ $kucing->usia }} · {{ $kucing->lokasi }}</p>
            </div>
        </div>

        <form action="{{ route('member.pengajuan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="id_kucing" value="{{ $kucing->id }}">

            <label for="no_hp">No. HP / WhatsApp</label>
            <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp', Auth::user()->no_hp) }}" required>

            <label for="alamat">Alamat lengkap</label>
            <input type="text" id="alamat" name="alamat" value="{{ old('alamat', Auth::user()->alamat) }}" required>

            <label for="jenis_tempat">Jenis tempat tinggal</label>
            <select id="jenis_tempat" name="jenis_tempat" required>
                <option value="">-- Pilih --</option>
                @foreach (['Rumah', 'Apartemen', 'Kos atau kontrakan'] as $opsi)
                    <option value="{{ $opsi }}" {{ old('jenis_tempat') == $opsi ? 'selected' : '' }}>{{ $opsi }}</option>
                @endforeach
            </select>

            <label for="pengalaman">Pengalaman memelihara kucing</label>
            <select id="pengalaman" name="pengalaman" required>
                <option value="">-- Pilih --</option>
                @foreach (['Pernah', 'Belum pernah'] as $opsi)
                    <option value="{{ $opsi }}" {{ old('pengalaman') == $opsi ? 'selected' : '' }}>{{ $opsi }}</option>
                @endforeach
            </select>

            <label for="alasan">Ceritakan alasan dan kondisi rumahmu (minimal 20 karakter)</label>
            <textarea id="alasan" name="alasan" rows="4" required>{{ old('alasan') }}</textarea>

            <label for="foto_rumah">Foto kondisi rumah</label>
            <input type="file" id="foto_rumah" name="foto_rumah" accept="image/png,image/jpeg" required>
            <p class="catatan">
                Foto bagian rumah tempat kucing akan tinggal, misalnya ruang tamu, tempat tidur kucing,
                pagar atau jendela. Format JPG atau PNG, maksimal 5 MB.
            </p>
            <img src="" class="preview-rumah" id="preview-rumah" alt="Pratinjau foto rumah" style="display:none">

            <div class="centang">
                <input type="checkbox" id="setuju" name="setuju" value="1" {{ old('setuju') ? 'checked' : '' }}>
                <label for="setuju">
                    Saya telah membaca dan menyetujui
                    <a href="{{ route('member.index') }}#persyaratan" target="_blank">persyaratan adopsi</a>.
                </label>
            </div>

            <div class="baris">
                <a href="{{ route('member.index') }}" class="tombol tombol-garis">← Kembali</a>
                <button type="submit" class="tombol">Kirim Pengajuan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Tampilkan pratinjau foto rumah yang baru dipilih
    document.getElementById('foto_rumah').addEventListener('change', function () {
        const file = this.files[0];
        const img = document.getElementById('preview-rumah');
        if (file) {
            img.src = URL.createObjectURL(file);
            img.style.display = 'block';
        } else {
            img.style.display = 'none';
        }
    });
</script>
@endpush