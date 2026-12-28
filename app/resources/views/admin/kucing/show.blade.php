@extends('admin.layout.main')
@section('title', 'Detail Kucing')

@section('content')
<div class="form-admin form-lebar">
    <div class="detail-grid">
        <div>
            @if ($kucing->foto)
                <img src="{{ asset('img/kucing/' . $kucing->foto) }}" alt="{{ $kucing->nama }}">
            @else
                <div class="tanpa-foto">Belum ada foto</div>
            @endif
        </div>
        <div>
            <h2 style="margin-top:0">{{ $kucing->nama }}</h2>
            <p>{{ $kucing->cerita }}</p>
            <div class="detail-baris"><span>Jenis kelamin</span><b>{{ $kucing->jenis_kelamin }}</b></div>
            <div class="detail-baris"><span>Perkiraan usia</span><b>{{ $kucing->usia }}</b></div>
            <div class="detail-baris"><span>Warna bulu</span><b>{{ $kucing->warna_bulu }}</b></div>
            <div class="detail-baris"><span>Lokasi penyelamatan</span><b>{{ $kucing->lokasi }}</b></div>
            <div class="detail-baris"><span>Kondisi kesehatan</span><b>{{ $kucing->kesehatan }}</b></div>
            <div class="detail-baris"><span>Karakter</span><b>{{ $kucing->karakter }}</b></div>
            <div class="detail-baris"><span>Status</span><b>{{ $kucing->label_status }}</b></div>
            <div class="detail-baris"><span>Kondisi</span><b>{{ $kucing->label_kondisi }}</b></div>
            @if ($kucing->catatan_pemeriksaan)
                <div class="detail-baris"><span>Catatan pemeriksaan</span><b>{{ $kucing->catatan_pemeriksaan }}</b></div>
            @endif
        </div>
    </div>

    <div class="baris">
        <a href="{{ route('admin.master.kucing.index') }}" class="tombol tombol-garis">← Kembali</a>
        <a href="{{ route('admin.master.kucing.edit', $kucing->id) }}" class="tombol">Edit</a>
    </div>
</div>
@endsection