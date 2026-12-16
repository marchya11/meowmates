@extends('admin.layout.main')
@section('title', 'Dashboard')

@section('content')
<p>Selamat datang, <b>{{ Auth::user()->nama }}</b> </p>

<div class="stat-grid">
    <div class="stat">
        <div class="angka">{{ $totalSiap }}</div>
        <div class="label">Kucing siap diadopsi</div>
    </div>
    <div class="stat">
        <div class="angka">{{ $totalDiadopsi }}</div>
        <div class="label">Kucing sudah diadopsi</div>
    </div>
    <div class="stat">
        <div class="angka">{{ $totalAdopter }}</div>
        <div class="label">Adopter terdaftar</div>
    </div>
</div>

<h3>Kucing terbaru</h3>
<table class="tabel">
    <thead>
        <tr>
            <th>#</th>
            <th>Foto</th>
            <th>Nama</th>
            <th>Jenis kelamin</th>
            <th>Lokasi</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($kucingTerbaru as $k)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    @if ($k->foto)
                        <img src="{{ asset('img/kucing/' . $k->foto) }}" alt="{{ $k->nama }}">
                    @else
                        
                    @endif
                </td>
                <td>{{ $k->nama }}</td>
                <td>{{ $k->jenis_kelamin }}</td>
                <td>{{ $k->lokasi }}</td>
                <td><span class="lencana">{{ ucfirst($k->status) }}</span></td>
            </tr>
        @empty
            <tr><td colspan="6">Belum ada data kucing.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection