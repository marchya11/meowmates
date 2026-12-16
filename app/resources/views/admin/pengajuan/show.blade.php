@extends('admin.layout.main')
@section('title', 'Detail Pengajuan Adopsi')

@section('content')
<div class="wadah">
    <h2 class="judul">Detail Pengajuan Adopsi</h2>

    <div class="form-admin form-lebar">
        <div class="ringkas-kucing">
            @if ($pengajuan->kucing && $pengajuan->kucing->foto)
                <img src="{{ asset('img/kucing/' . $pengajuan->kucing->foto) }}" alt="{{ $pengajuan->kucing->nama }}">
            @else
                <div class="tanpa-foto-kecil"></div>
            @endif
            <div>
                <h3>{{ $pengajuan->kucing->nama ?? '-' }}</h3>
                <p>
                    {{ $pengajuan->kucing->jenis_kelamin ?? '-' }}
                    · {{ $pengajuan->kucing->usia ?? '-' }}
                    · {{ $pengajuan->kucing->lokasi ?? '-' }}
                </p>
            </div>
        </div>

        <div class="detail-baris"><span>Kode pengajuan</span><b>{{ $pengajuan->kode }}</b></div>
        <div class="detail-baris"><span>Tanggal pengajuan</span><b>{{ $pengajuan->created_at->format('d-m-Y H:i') }}</b></div>
        <div class="detail-baris">
            <span>Status</span>
            <span class="lencana status-{{ $pengajuan->status }}">{{ ucfirst($pengajuan->status) }}</span>
        </div>
        <div class="detail-baris"><span>Nama pemohon</span><b>{{ $pengajuan->user->nama ?? '-' }}</b></div>
        <div class="detail-baris"><span>Email pemohon</span><b>{{ $pengajuan->user->email ?? '-' }}</b></div>
        <div class="detail-baris"><span>No. HP</span><b>{{ $pengajuan->no_hp }}</b></div>
        <div class="detail-baris"><span>Alamat</span><b>{{ $pengajuan->alamat }}</b></div>
        <div class="detail-baris"><span>Tempat tinggal</span><b>{{ $pengajuan->jenis_tempat }}</b></div>
        <div class="detail-baris"><span>Pengalaman</span><b>{{ $pengajuan->pengalaman }}</b></div>

        <p><b>Alasan dan kondisi rumah</b></p>
        <p>{{ $pengajuan->alasan }}</p>

        <p><b>Foto kondisi rumah</b></p>
        @if ($pengajuan->foto_rumah)
            <a href="{{ asset('img/rumah/' . $pengajuan->foto_rumah) }}" target="_blank">
                <img src="{{ asset('img/rumah/' . $pengajuan->foto_rumah) }}" class="foto-rumah" alt="Foto kondisi rumah">
            </a>
            <p class="catatan">Klik foto untuk memperbesar.</p>
        @else
            <p class="catatan">Belum ada foto.</p>
        @endif

        @if (!in_array($pengajuan->status, ['disetujui', 'ditolak', 'dibatalkan']))
            <form action="{{ route('admin.pengajuan.proses', $pengajuan->id) }}" method="POST">
                @csrf
                @method('PUT')

                <label for="status">Keputusan / Status</label>
                <select id="status" name="status" required>
                    <option value="">-- Pilih status --</option>
                    <option value="ditinjau" {{ old('status', $pengajuan->status) == 'ditinjau' ? 'selected' : '' }}>Ditinjau</option>
                    <option value="disetujui" {{ old('status', $pengajuan->status) == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="ditolak" {{ old('status', $pengajuan->status) == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
                @error('status')
                    <span class="salah">{{ $message }}</span>
                @enderror

                <label for="catatan_admin">Catatan admin</label>
                <textarea id="catatan_admin" name="catatan_admin" rows="3">{{ old('catatan_admin', $pengajuan->catatan_admin) }}</textarea>
                @error('catatan_admin')
                    <span class="salah">{{ $message }}</span>
                @enderror

                <div class="baris">
                    <a href="{{ route('admin.pengajuan.index') }}" class="tombol tombol-garis">← Kembali</a>
                    <button type="submit" class="tombol">Simpan Status</button>
                </div>
            </form>
        @else
            @if ($pengajuan->catatan_admin)
                <p><b>Catatan dari admin</b></p>
                <p>{{ $pengajuan->catatan_admin }}</p>
            @endif
            <p class="catatan">Pengajuan ini sudah {{ $pengajuan->status }} dan tidak bisa diubah lagi.</p>

            <div class="baris">
                <a href="{{ route('admin.pengajuan.index') }}" class="tombol tombol-garis">← Kembali</a>
                @if ($pengajuan->status == 'disetujui')
                    <a href="{{ route('admin.pengajuan.bukti', $pengajuan->id) }}" target="_blank" class="tombol">Cetak Bukti Adopsi</a>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection