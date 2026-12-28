@extends('admin.layout.main')
@section('title', 'Detail Kabar Kucing')

@section('content')
<div class="wadah">
    <h2 class="judul">Detail Kabar Kucing</h2>

    <div class="form-admin form-lebar">
        <div class="ringkas-kucing">
            @if ($kabar->kucing && $kabar->kucing->foto)
                <img src="{{ asset('img/kucing/' . $kabar->kucing->foto) }}" alt="{{ $kabar->kucing->nama }}">
            @else
                <div class="tanpa-foto-kecil"></div>
            @endif
            <div>
                <h3>{{ $kabar->kucing->nama ?? '-' }}</h3>
                <p>Diadopsi oleh {{ $kabar->user->nama ?? '-' }}</p>
                @if ($kabar->kucing)
                    <span class="lencana kondisi-{{ $kabar->kucing->kondisi ?: 'sehat' }}">{{ $kabar->kucing->label_kondisi }}</span>
                @endif
            </div>
        </div>

        <div class="detail-baris"><span>Tanggal kabar</span><b>{{ $kabar->created_at->format('d-m-Y H:i') }}</b></div>
        <div class="detail-baris">
            <span>Kondisi menurut adopter</span>
            <span class="lencana kabar-{{ $kabar->kondisi }}">{{ $kabar->label_kondisi }}</span>
        </div>
        <div class="detail-baris"><span>Kode pengajuan</span><b>{{ $kabar->pengajuan->kode ?? '-' }}</b></div>
        <div class="detail-baris"><span>No. HP adopter</span><b>{{ $kabar->pengajuan->no_hp ?? '-' }}</b></div>

        <p><b>Catatan dari adopter</b></p>
        <p>{{ $kabar->catatan }}</p>

        @if ($kabar->balasan_admin)
            <div class="kotak-info">
                <b>Balasan admin</b>
                <p class="catatan">{{ optional($kabar->dibalas_at)->format('d-m-Y H:i') }}</p>
                <p>{{ $kabar->balasan_admin }}</p>
            </div>
        @endif

        <form action="{{ route('admin.kabar.balas', $kabar->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label for="balasan_admin">{{ $kabar->balasan_admin ? 'Ubah balasan' : 'Balasan untuk adopter' }}</label>
            <textarea id="balasan_admin" name="balasan_admin" rows="3" required>{{ old('balasan_admin', $kabar->balasan_admin) }}</textarea>
            @error('balasan_admin')
                <span class="salah">{{ $message }}</span>
            @enderror

            <label for="kondisi_kucing">Kondisi kucing di sistem</label>
            <select id="kondisi_kucing" name="kondisi_kucing" required>
                <option value="sehat" {{ old('kondisi_kucing', $kabar->kucing->kondisi ?? 'sehat') == 'sehat' ? 'selected' : '' }}>Sehat</option>
                <option value="pemeriksaan" {{ old('kondisi_kucing', $kabar->kucing->kondisi ?? 'sehat') == 'pemeriksaan' ? 'selected' : '' }}>Dalam pemeriksaan</option>
            </select>

            <label for="catatan_pemeriksaan">Catatan pemeriksaan (jika dalam pemeriksaan)</label>
            <textarea id="catatan_pemeriksaan" name="catatan_pemeriksaan" rows="2">{{ old('catatan_pemeriksaan', $kabar->kucing->catatan_pemeriksaan ?? '') }}</textarea>
            <p class="catatan">Kabar "Sakit" otomatis menandai kucing sebagai dalam pemeriksaan. Ubah kembali ke Sehat kalau sudah pulih.</p>

            <div class="baris">
                <a href="{{ route('admin.kabar.index') }}" class="tombol tombol-garis">← Kembali</a>
                <button type="submit" class="tombol">Kirim Balasan</button>
            </div>
        </form>
    </div>
</div>
@endsection
