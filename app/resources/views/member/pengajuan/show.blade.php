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
            <span class="lencana status-{{ $pengajuan->status }}">{{ $pengajuan->label_status }}</span>
        </div>
        @if ($pengajuan->tanggal_serah_terima)
            <div class="detail-baris"><span>Jadwal serah terima</span><b>{{ $pengajuan->tanggal_serah_terima->format('d-m-Y') }}</b></div>
        @endif
        @if ($pengajuan->diserahkan_at)
            <div class="detail-baris"><span>Serah terima selesai</span><b>{{ $pengajuan->diserahkan_at->format('d-m-Y') }}</b></div>
        @endif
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

        @if ($pengajuan->status == 'disetujui')
            <div class="kotak-info kotak-kuning">
                <b>Pengajuanmu disetujui</b>
                <p>Admin akan menentukan jadwal serah terima. Bukti adopsi bisa dicetak setelah jadwalnya keluar.</p>
            </div>
        @endif

        @if ($pengajuan->status == 'serah_terima')
            <div class="kotak-info kotak-kuning">
                <b>Menunggu serah terima</b>
                <p>Cetak bukti adopsi dan bawa bersama identitas aslimu pada
                    {{ optional($pengajuan->tanggal_serah_terima)->format('d-m-Y') }}.</p>
            </div>
        @endif

        @if ($pengajuan->status == 'dibatalkan' && $pengajuan->alasan_batal)
            <div class="kotak-info kotak-merah">
                <b>Adopsi dibatalkan oleh {{ $pengajuan->batal_oleh == 'adopter' ? 'kamu' : 'admin' }}</b>
                <p>{{ $pengajuan->alasan_batal }}</p>
            </div>
        @endif

        <div class="baris">
            <a href="{{ route('member.pengajuan.index') }}" class="tombol tombol-garis">← Kembali</a>
            @if ($pengajuan->bolehCetakBukti())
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

        @if ($pengajuan->adaPermintaanBatal())
            <div class="kotak-info kotak-kuning">
                <b>Permintaan pembatalan sedang menunggu admin</b>
                <p class="catatan">Dikirim pada {{ $pengajuan->batal_diminta_at->format('d-m-Y H:i') }}</p>
                <p>{{ $pengajuan->alasan_batal }}</p>
            </div>
        @elseif ($pengajuan->bisaDibatalkanSetelahDisetujui())
            <details class="lipat">
                <summary>Ingin membatalkan adopsi ini?</summary>
                <form action="{{ route('member.pengajuan.mintaBatal', $pengajuan->id) }}" method="POST"
                      onsubmit="return confirm('Kirim permintaan pembatalan ke admin?')">
                    @csrf
                    @method('PUT')
                    <label for="alasan_batal">Alasan pembatalan</label>
                    <textarea id="alasan_batal" name="alasan_batal" rows="3" required>{{ old('alasan_batal') }}</textarea>
                    @error('alasan_batal')
                        <span class="salah">{{ $message }}</span>
                    @enderror
                    <p class="catatan">Permintaan ini diperiksa admin dulu sebelum adopsi dibatalkan.</p>
                    <div class="baris">
                        <button type="submit" class="tombol tombol-garis">Kirim permintaan</button>
                    </div>
                </form>
            </details>
        @endif

        @if ($pengajuan->status == 'selesai')
            <h3>Kabar kondisi {{ $pengajuan->kucing->nama }}</h3>

            @if ($pengajuan->kucing->dalamPemeriksaan())
                <div class="kotak-info kotak-merah">
                    <b>{{ $pengajuan->kucing->nama }} sedang dalam pemeriksaan</b>
                    @if ($pengajuan->kucing->catatan_pemeriksaan)
                        <p>{{ $pengajuan->kucing->catatan_pemeriksaan }}</p>
                    @endif
                </div>
            @endif

            <form action="{{ route('member.kabar.store', $pengajuan->id) }}" method="POST">
                @csrf
                <label for="kondisi">Kondisi saat ini</label>
                <select id="kondisi" name="kondisi" required>
                    <option value="">-- Pilih kondisi --</option>
                    <option value="sehat" {{ old('kondisi') == 'sehat' ? 'selected' : '' }}>Sehat</option>
                    <option value="kurang_sehat" {{ old('kondisi') == 'kurang_sehat' ? 'selected' : '' }}>Kurang sehat</option>
                    <option value="sakit" {{ old('kondisi') == 'sakit' ? 'selected' : '' }}>Sakit (perlu diperiksa)</option>
                </select>
                @error('kondisi')
                    <span class="salah">{{ $message }}</span>
                @enderror

                <label for="catatan">Ceritakan kondisinya</label>
                <textarea id="catatan" name="catatan" rows="3" required>{{ old('catatan') }}</textarea>
                @error('catatan')
                    <span class="salah">{{ $message }}</span>
                @enderror

                <div class="baris">
                    <button type="submit" class="tombol">Kirim Kabar</button>
                </div>
            </form>

            @foreach ($pengajuan->kabar as $k)
                <div class="kabar-item">
                    <div>
                        <span class="lencana kabar-{{ $k->kondisi }}">{{ $k->label_kondisi }}</span>
                        <span class="catatan">{{ $k->created_at->format('d-m-Y H:i') }}</span>
                    </div>
                    <p>{{ $k->catatan }}</p>
                    @if ($k->balasan_admin)
                        <div class="balasan">
                            <b>Balasan admin</b>
                            <p>{{ $k->balasan_admin }}</p>
                        </div>
                    @endif
                </div>
            @endforeach
        @endif
    </div>
</div>
@endsection