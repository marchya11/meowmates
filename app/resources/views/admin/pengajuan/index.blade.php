@extends('admin.layout.main')
@section('title', 'Daftar Pengajuan Adopsi')

@section('content')
<div class="wadah">
    <h2 class="judul">Daftar Pengajuan Adopsi</h2>

    @php
        $opsiStatus = [
            '' => 'Semua status',
            'menunggu' => 'Menunggu',
            'ditinjau' => 'Ditinjau',
            'disetujui' => 'Disetujui',
            'serah_terima' => 'Menunggu serah terima',
            'selesai' => 'Selesai',
            'ditolak' => 'Ditolak',
            'dibatalkan' => 'Dibatalkan',
        ];
        $statusSaatIni = request('status', '');
    @endphp

    <form action="{{ route('admin.pengajuan.index') }}" method="GET" class="cari" id="formFilterStatus">
        <div class="kotak-pilih" id="kotakPilihStatus">
            <input type="hidden" name="status" id="inputStatus" value="{{ $statusSaatIni }}">
            <button type="button" class="kotak-kepala" id="kepalaStatus">
                <span id="teksStatus">{{ $opsiStatus[$statusSaatIni] ?? 'Semua status' }}</span>
                <span class="panah-status">▾</span>
            </button>
            <div class="kotak-daftar" id="daftarStatus">
                @foreach ($opsiStatus as $nilai => $label)
                    <button type="button"
                            class="item-status {{ $statusSaatIni === $nilai ? 'aktif' : '' }}"
                            data-value="{{ $nilai }}">
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>

        <button type="submit" class="tombol">Filter</button>
        @if (request()->filled('status'))
            <a href="{{ route('admin.pengajuan.index') }}" class="tombol tombol-garis">Reset</a>
        @endif
    </form>

    @if ($pengajuan->isEmpty())
        <div class="form-admin" style="max-width:none">
            <p>Belum ada data pengajuan adopsi.</p>
        </div>
    @else
        <table class="tabel">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Kode</th>
                    <th>Pemohon</th>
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
                        <td>{{ $p->user->nama ?? '-' }}</td>
                        <td>
                            @if ($p->kucing && $p->kucing->foto)
                                <img src="{{ asset('img/kucing/' . $p->kucing->foto) }}" alt="{{ $p->kucing->nama }}">
                            @endif
                            {{ $p->kucing->nama ?? '-' }}
                        </td>
                        <td>{{ $p->created_at->format('d-m-Y') }}</td>
                        <td><span class="lencana status-{{ $p->status }}">{{ $p->label_status }}</span>
                            @if ($p->adaPermintaanBatal())
                                <span class="lencana kondisi-pemeriksaan">Minta batal</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.pengajuan.show', $p->id) }}" class="btn-kecil">Detail</a>
                            @if ($p->bolehCetakBukti())
                                <a href="{{ route('admin.pengajuan.bukti', $p->id) }}" target="_blank" class="btn-kecil">Cetak Bukti</a>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="aksi-bawah">
        <a href="{{ route('admin.dashboard') }}" class="tombol tombol-garis">← Kembali</a>
    </div>
</div>

<style>
.kotak-pilih {
    position: relative;
    display: inline-block;
}

.kotak-kepala {
    display: inline-flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    min-width: 175px;
    padding: 10px 14px;
    border-radius: 12px;
    border: 1.5px solid #2b2927;
    background: #fffdf9;
    color: #2b2927;
    font-family: inherit;
    font-size: 14px;
    cursor: pointer;
}

.kotak-daftar {
    display: none;
    position: absolute;
    top: calc(100% + 4px);
    left: 0;
    width: 100%;
    padding: 4px;
    border-radius: 12px;
    border: 1.5px solid #2b2927;
    background: #fffdf9;
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
    z-index: 50;
}

.kotak-daftar.buka {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.item-status {
    width: 100%;
    text-align: left;
    padding: 8px 10px;
    border: none;
    border-radius: 8px;
    background: transparent;
    color: #2b2927;
    font-family: inherit;
    font-size: 14px;
    cursor: pointer;
}

.item-status:hover {
    background: #f2eadc;
}

.item-status.aktif {
    background: #2b2927;
    color: #fffdf9;
    font-weight: 500;
}
</style>

<script>
(function () {
    const kotak = document.getElementById('kotakPilihStatus');
    const kepala = document.getElementById('kepalaStatus');
    const daftar = document.getElementById('daftarStatus');
    const input = document.getElementById('inputStatus');
    const teks = document.getElementById('teksStatus');
    const form = document.getElementById('formFilterStatus');

    if (!kotak || !kepala || !daftar) return;

    kepala.addEventListener('click', function (e) {
        e.stopPropagation();
        daftar.classList.toggle('buka');
    });

    daftar.querySelectorAll('.item-status').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const val = this.getAttribute('data-value');
            input.value = val;
            teks.textContent = this.textContent.trim();

            daftar.querySelectorAll('.item-status').forEach(function (el) {
                el.classList.remove('aktif');
            });
            this.classList.add('aktif');

            daftar.classList.remove('buka');
            form.submit();
        });
    });

    document.addEventListener('click', function (e) {
        if (!kotak.contains(e.target)) {
            daftar.classList.remove('buka');
        }
    });
})();
</script>
@endsection