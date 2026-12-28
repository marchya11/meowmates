@extends('admin.layout.main')
@section('title', 'Detail Pengajuan Adopsi')

@section('content')
@php
    $pilihan = $pengajuan->statusBerikutnya();
    $labelPilihan = [
        'ditinjau' => 'Ditinjau',
        'disetujui' => 'Disetujui',
        'ditolak' => 'Ditolak',
        'serah_terima' => 'Menunggu serah terima (jadwalkan)',
        'selesai' => 'Selesai (serah terima sudah dilakukan)',
    ];
@endphp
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
                @if ($pengajuan->kucing && $pengajuan->kucing->dalamPemeriksaan())
                    <span class="lencana kondisi-pemeriksaan">Dalam pemeriksaan</span>
                @endif
            </div>
        </div>

        <div class="detail-baris"><span>Kode pengajuan</span><b>{{ $pengajuan->kode }}</b></div>
        <div class="detail-baris"><span>Tanggal pengajuan</span><b>{{ $pengajuan->created_at->format('d-m-Y H:i') }}</b></div>
        <div class="detail-baris">
            <span>Status</span>
            <span class="lencana status-{{ $pengajuan->status }}">{{ $pengajuan->label_status }}</span>
        </div>
        @if ($pengajuan->tanggal_serah_terima)
            <div class="detail-baris"><span>Jadwal serah terima</span><b>{{ $pengajuan->tanggal_serah_terima->format('d-m-Y') }}</b></div>
        @endif
        @if ($pengajuan->diserahkan_at)
            <div class="detail-baris"><span>Serah terima selesai</span><b>{{ $pengajuan->diserahkan_at->format('d-m-Y H:i') }}</b></div>
        @endif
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

        @if ($pengajuan->catatan_admin)
            <p><b>Catatan admin</b></p>
            <p>{{ $pengajuan->catatan_admin }}</p>
        @endif

        @if ($pengajuan->status == 'dibatalkan' && $pengajuan->alasan_batal)
            <div class="kotak-info kotak-merah">
                <b>Adopsi dibatalkan oleh {{ $pengajuan->batal_oleh == 'adopter' ? 'adopter' : 'admin' }}</b>
                <p>{{ $pengajuan->alasan_batal }}</p>
            </div>
        @endif

        @if ($pengajuan->adaPermintaanBatal())
            <div class="kotak-info kotak-kuning">
                <b>Permintaan pembatalan dari adopter</b>
                <p class="catatan">Diminta pada {{ $pengajuan->batal_diminta_at->format('d-m-Y H:i') }}</p>
                <p>{{ $pengajuan->alasan_batal }}</p>

                <div class="baris">
                    <form action="{{ route('admin.pengajuan.batalAdopsi', $pengajuan->id) }}" method="POST"
                          onsubmit="return confirm('Setujui pembatalan? Kucing akan kembali berstatus siap diadopsi.')">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="catatan_admin" value="">
                        <button type="submit" class="tombol">Setujui pembatalan</button>
                    </form>
                </div>

                <form action="{{ route('admin.pengajuan.tolakBatal', $pengajuan->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <label for="catatan_tolak">Alasan menolak pembatalan</label>
                    <textarea id="catatan_tolak" name="catatan_admin" rows="2" required></textarea>
                    <div class="baris">
                        <button type="submit" class="tombol tombol-garis">Tolak pembatalan</button>
                    </div>
                </form>
            </div>
        @endif

        @if (!empty($pilihan) && !$pengajuan->adaPermintaanBatal())
            <form action="{{ route('admin.pengajuan.proses', $pengajuan->id) }}" method="POST">
                @csrf
                @method('PUT')

                <label for="status">Ubah status ke</label>
                <select id="status" name="status" required>
                    <option value="">-- Pilih status --</option>
                    @foreach ($pilihan as $p)
                        <option value="{{ $p }}" {{ old('status') == $p ? 'selected' : '' }}>{{ $labelPilihan[$p] ?? ucfirst($p) }}</option>
                    @endforeach
                </select>
                @error('status')
                    <span class="salah">{{ $message }}</span>
                @enderror

                <div id="kotak-tanggal" style="display:none">
                    <label for="tanggal_serah_terima">Tanggal serah terima</label>
                    <input type="date" id="tanggal_serah_terima" name="tanggal_serah_terima"
                           min="{{ now()->format('Y-m-d') }}"
                           value="{{ old('tanggal_serah_terima', optional($pengajuan->tanggal_serah_terima)->format('Y-m-d')) }}">
                    @error('tanggal_serah_terima')
                        <span class="salah">{{ $message }}</span>
                    @enderror
                    <p class="catatan">Bukti adopsi bisa dicetak adopter setelah status ini dipilih.</p>
                </div>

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
            @if (empty($pilihan))
                <p class="catatan">Pengajuan ini sudah {{ strtolower($pengajuan->label_status) }} dan statusnya tidak bisa diubah lagi.</p>
            @endif
            <div class="baris">
                <a href="{{ route('admin.pengajuan.index') }}" class="tombol tombol-garis">← Kembali</a>
                @if ($pengajuan->bolehCetakBukti())
                    <a href="{{ route('admin.pengajuan.bukti', $pengajuan->id) }}" target="_blank" class="tombol">Cetak Bukti Adopsi</a>
                @endif
            </div>
        @endif

        @if (!empty($pilihan) && !$pengajuan->adaPermintaanBatal() && $pengajuan->bolehCetakBukti())
            <div class="baris">
                <a href="{{ route('admin.pengajuan.bukti', $pengajuan->id) }}" target="_blank" class="tombol tombol-garis">Cetak Bukti Adopsi</a>
            </div>
        @endif

        @if ($pengajuan->bisaDibatalkanSetelahDisetujui() && !$pengajuan->adaPermintaanBatal())
            <details class="lipat">
                <summary>Batalkan adopsi ini</summary>
                <form action="{{ route('admin.pengajuan.batalAdopsi', $pengajuan->id) }}" method="POST"
                      onsubmit="return confirm('Batalkan adopsi ini? Kucing akan kembali berstatus siap diadopsi.')">
                    @csrf
                    @method('PUT')
                    <label for="alasan_batal">Alasan pembatalan</label>
                    <textarea id="alasan_batal" name="alasan_batal" rows="3" required>{{ old('alasan_batal') }}</textarea>
                    @error('alasan_batal')
                        <span class="salah">{{ $message }}</span>
                    @enderror
                    <div class="baris">
                        <button type="submit" class="tombol tombol-garis">Batalkan adopsi</button>
                    </div>
                </form>
            </details>
        @endif

        @if ($pengajuan->kabar->isNotEmpty())
            <h3>Kabar kondisi kucing</h3>
            @foreach ($pengajuan->kabar as $k)
                <div class="kabar-item">
                    <div>
                        <span class="lencana kabar-{{ $k->kondisi }}">{{ $k->label_kondisi }}</span>
                        <span class="catatan">{{ $k->created_at->format('d-m-Y H:i') }}</span>
                    </div>
                    <p>{{ $k->catatan }}</p>
                    <a href="{{ route('admin.kabar.show', $k->id) }}" class="btn-kecil">
                        {{ $k->balasan_admin ? 'Lihat balasan' : 'Balas' }}
                    </a>
                </div>
            @endforeach
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const pilih = document.getElementById('status');
    const kotak = document.getElementById('kotak-tanggal');
    if (!pilih || !kotak) return;

    function atur() {
        const perlu = pilih.value === 'serah_terima';
        kotak.style.display = perlu ? 'block' : 'none';
        document.getElementById('tanggal_serah_terima').required = perlu;
    }
    pilih.addEventListener('change', atur);
    atur();
})();
</script>
@endpush
