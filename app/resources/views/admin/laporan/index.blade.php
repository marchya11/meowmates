@extends('admin.layout.main')
@section('title', 'Laporan Adopsi Bulanan')

@section('content')
<div class="wadah">
    <form action="{{ route('admin.laporan.index') }}" method="GET" class="cari filter-laporan">
        <select name="bulan" class="select-status">
            @foreach ($namaBulan as $angka => $nama)
                <option value="{{ $angka }}" {{ $bulan == $angka ? 'selected' : '' }}>{{ $nama }}</option>
            @endforeach
        </select>
        <select name="tahun" class="select-status">
            @foreach ($daftarTahun as $t)
                <option value="{{ $t }}" {{ $tahun == $t ? 'selected' : '' }}>{{ $t }}</option>
            @endforeach
        </select>
        <button type="submit" class="tombol">Tampilkan</button>
    </form>

    <div class="bar-atas">
        <span>Periode: <b>{{ $namaBulan[$bulan] }} {{ $tahun }}</b></span>
        <div>
            <a href="{{ route('admin.laporan.pdf', ['bulan' => $bulan, 'tahun' => $tahun]) }}" target="_blank" class="btn-kecil">Unduh PDF</a>
            <a href="{{ route('admin.laporan.excel', ['bulan' => $bulan, 'tahun' => $tahun]) }}" class="btn-kecil">Unduh Excel</a>
        </div>
    </div>

    <div class="stat-grid">
        <div class="stat">
            <div class="angka">{{ $ringkasan['selesai'] }}</div>
            <div class="label">Adopsi selesai (serah terima)</div>
        </div>
        <div class="stat">
            <div class="angka">{{ $ringkasan['adopter_unik'] }}</div>
            <div class="label">Pengadopsi</div>
        </div>
        <div class="stat">
            <div class="angka">{{ $ringkasan['pengajuan_masuk'] }}</div>
            <div class="label">Pengajuan masuk</div>
        </div>
    </div>
    <p class="catatan">Pada bulan ini: {{ $ringkasan['ditolak'] }} pengajuan ditolak dan {{ $ringkasan['dibatalkan'] }} dibatalkan (dihitung dari pengajuan yang masuk bulan ini).</p>

    <h3>Daftar pengadopsi</h3>
    @if ($pengadopsi->isEmpty())
        <div class="form-admin" style="max-width:none">
            <p>Belum ada adopsi yang selesai pada bulan ini.</p>
        </div>
    @else
        <table class="tabel">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Kode</th>
                    <th>Pengadopsi</th>
                    <th>Kontak</th>
                    <th>Kucing</th>
                    <th>Serah terima</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pengadopsi as $p)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $p->kode }}</td>
                        <td>{{ $p->user->nama ?? '-' }}<br><span class="catatan">{{ $p->user->email ?? '' }}</span></td>
                        <td>{{ $p->no_hp }}</td>
                        <td>{{ $p->kucing->nama ?? '-' }}</td>
                        <td>{{ optional($p->diserahkan_at)->format('d-m-Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
