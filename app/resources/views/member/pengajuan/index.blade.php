@extends('member.layout.main')
@section('title', 'Adopsi Saya')

@section('content')
<div class="wadah">
    <h2 class="judul">Adopsi Saya</h2>

    @if ($pengajuan->isEmpty())
        <div class="form-admin" style="max-width:none">
            <p>Kamu belum pernah mengajukan adopsi.</p>
            <a href="{{ route('member.index') }}#kucing" class="tombol">Cari kucing</a>
        </div>
    @else
        <table class="tabel">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Kode</th>
                    <th>Kucing</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pengajuan as $p)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $p->kode }}</td>
                        <td>
                            @if ($p->kucing->foto)
                                <img src="{{ asset('img/kucing/' . $p->kucing->foto) }}" alt="{{ $p->kucing->nama }}">
                            @endif
                            {{ $p->kucing->nama }}
                        </td>
                        <td>{{ $p->created_at->format('d-m-Y') }}</td>
                        <td><span class="lencana status-{{ $p->status }}">{{ $p->label_status }}</span>
                            @if ($p->adaPermintaanBatal())
                                <span class="lencana kondisi-pemeriksaan">Minta batal</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('member.pengajuan.show', $p->id) }}" class="btn-kecil">Detail</a>
                            @if ($p->status == 'menunggu')
                                <form action="{{ route('member.pengajuan.batal', $p->id) }}" method="POST"
                                      style="display:inline"
                                      onsubmit="return confirm('Yakin ingin membatalkan pengajuan {{ $p->kode }}?')">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="btn-kecil btn-bahaya">Batalkan</button>
                                </form>
                            @endif
                            @if ($p->bolehCetakBukti())
                                <a href="{{ route('member.pengajuan.bukti', $p->id) }}" target="_blank" class="btn-kecil">Cetak Bukti</a>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="aksi-bawah">
        <a href="{{ route('member.index') }}" class="tombol tombol-garis">← Kembali</a>
    </div>
</div>
@endsection