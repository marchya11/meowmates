@extends('member.layout.main')
@section('title', 'Detail Pengajuan')

@section('content')
<div class="wadah">
    <h2 class="judul">Detail Pengajuan</h2>

    <div class="form-admin form-lebar">
        <div class="ringkas-kucing">
            @if ($pengajuan->kucing->foto)
                <img src="{{ asset('img/kucing/' . $pengajuan->kucing->foto) }}" alt="{{ $pengajuan->kucing->nama }}">
            @else
                <div class="tanpa-foto-kecil"></div>
            @endif
            <div>
                <h3>{{ $pengajuan->kucing->nama }}</h3>
                <p>{{ $pengajuan->kucing->jenis_kelamin }} · {{ $pengajuan->kucing->usia }} · {{ $pengajuan->kucing->lokasi }}</p>
            </div>
        </div>

        <div class="detail-baris"><span>Kode pengajuan</span><b>{{ $pengajuan->kode }}</b></div>
        <div class="detail-baris"><span>Tanggal pengajuan</span><b>{{ $pengajuan->created_at->format('d-m-Y H:i') }}</b></div>
        <div class="detail-baris">
            <span>Status</span>
            <span class="lencana status-{{ $pengajuan->status }}">{{ ucfirst($pengajuan->status) }}</span>
        </div>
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

        @if ($pengajuan->catatan_admin)
            <p><b>Catatan dari admin</b></p>
            <p>{{ $pengajuan->catatan_admin }}</p>
        @endif

        <div class="baris">
            <a href="{{ route('member.pengajuan.index') }}" class="tombol tombol-garis">← Kembali</a>
            @if ($pengajuan->status == 'disetujui')
                <a href="{{ route('member.pengajuan.bukti', $pengajuan->id) }}" target="_blank" class="tombol">Cetak Bukti</a>
            @endif
            @if ($pengajuan->status == 'menunggu')
                <form action="{{ route('member.pengajuan.batal', $pengajuan->id) }}" method="POST"
                      onsubmit="return confirm('Yakin ingin membatalkan pengajuan ini?')">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="tombol">Batalkan Pengajuan</button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection