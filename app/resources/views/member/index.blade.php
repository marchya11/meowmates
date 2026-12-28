@extends('member.layout.main')
@section('title', 'Katalog Kucing')

@section('content')
<div class="wadah">

    <div class="hero">
        <div class="hero-teks">
            <h1>Temukan teman untuk pulang.</h1>
            <p>Beri kucing yang diselamatkan kesempatan baru. Kenali mereka.</p>
            <a href="#kucing" class="tombol">Cari kucing ↗</a>
        </div>
        <div class="hero-gambar">
            <img src="{{ asset('img/family.jfif') }}" alt="Kucing">
        </div>
    </div>

    
    <h2 class="judul" id="kucing">Kucing siap diadopsi</h2>

    <form action="{{ route('member.index') }}" method="GET" class="cari">
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama atau lokasi...">
        <button type="submit" class="tombol">Cari kucing</button>
    </form>

    <div class="grid">
        @forelse ($kucing as $k)
            <div class="kartu">
                <div class="foto">
                    @if ($k->foto)
                        <img src="{{ asset('img/kucing/' . $k->foto) }}" alt="{{ $k->nama }}">
                    @endif
                </div>
                <div class="isi">
                    <h3>{{ $k->nama }}</h3>
                    <p>{{ $k->jenis_kelamin }} · {{ $k->usia }}</p>
                    <p>{{ $k->lokasi }}</p>
                    @if ($k->dalamPemeriksaan())
                        <span class="lencana kondisi-pemeriksaan">Dalam pemeriksaan</span>
                    @endif
                    <a href="#" class="detail" onclick="detailKucing({{ $k->id }}); return false;">Lihat detail →</a>
                </div>
            </div>
        @empty
            <p>Belum ada kucing yang cocok dengan pencarianmu.</p>
        @endforelse
    </div>

    
    <h2 class="judul" id="cara">Cara adopsi</h2>
    <div class="langkah">
        <div><div class="nomor">01</div><h4>Temukan temanmu</h4><p>Kenali karakter dan cerita penyelamatannya.</p></div>
        <div><div class="nomor">02</div><h4>Ajukan adopsi</h4><p>Ceritakan dirimu dan kondisi rumahmu.</p></div>
        <div><div class="nomor">03</div><h4>Kenalan &amp; verifikasi</h4><p>Admin meninjau dan mengatur pertemuan.</p></div>
        <div><div class="nomor">04</div><h4>Pulang bersama</h4><p>Tanda tangani serah terima dan bagikan kabar.</p></div>
    </div>

    
    <div class="komitmen" id="persyaratan">
        <div>
            <h2>Sebelum mengadopsi</h2>
            <p>Pastikan kamu siap merawat dan memberi mereka rumah untuk selamanya.</p>
        </div>
        <div>
            <div class="syarat"><b>01</b><span>Berusia 21+ tahun dan memiliki identitas diri.</span></div>
            <div class="syarat"><b>02</b><span>Mendapat persetujuan seluruh penghuni rumah.</span></div>
            <div class="syarat"><b>03</b><span>Menyiapkan rumah aman, makanan, dan perawatan medis.</span></div>
            <div class="syarat"><b>04</b><span>Menyertakan foto kondisi rumah tempat kucing akan tinggal.</span></div>
            <div class="syarat"><b>05</b><span>Tidak menjual, menelantarkan, atau memindahtangankan kucing.</span></div>
            <div class="syarat"><b>06</b><span>Bersedia diverifikasi dan mengirim kabar berkala.</span></div>
        </div>
    </div>

</div>

<div class="modal" id="modalDetail">
    <div class="modal-isi modal-lebar">
        <div class="modal-kepala">
            <h3 id="d-nama"></h3>
            <button class="tutup" onclick="tutupModal('modalDetail')">&times;</button>
        </div>
        <div class="detail-foto" id="d-foto"></div>
        <p id="d-cerita"></p>
        <div class="detail-baris"><span>Jenis kelamin</span><b id="d-kelamin"></b></div>
        <div class="detail-baris"><span>Perkiraan usia</span><b id="d-usia"></b></div>
        <div class="detail-baris"><span>Warna bulu</span><b id="d-warna"></b></div>
        <div class="detail-baris"><span>Lokasi penyelamatan</span><b id="d-lokasi"></b></div>
        <div class="detail-baris"><span>Kondisi kesehatan</span><b id="d-kesehatan"></b></div>
        <div class="detail-baris"><span>Karakter</span><b id="d-karakter"></b></div>
        <div class="modal-kaki">
            <button class="tombol tombol-garis" onclick="tutupModal('modalDetail')">← Kembali</button>
            <a href="#" class="tombol" id="d-ajukan" onclick="return ajukanAdopsi()">Ajukan Adopsi</a>
        </div>
    </div>
</div>

<div class="modal" id="modalLogin">
    <div class="modal-isi">
        <div class="modal-kepala">
            <h3>Masuk</h3>
            <button class="tutup" onclick="tutupModal('modalLogin')">&times;</button>
        </div>

        <div id="notif-login"></div>

        <form action="{{ route('loginMember') }}" method="POST">
            @csrf
            <label for="login-email">Email</label>
            <input type="email" id="login-email" name="email" required>

            <label for="login-password">Password</label>
            <input type="password" id="login-password" name="password" required>

            <div class="modal-kaki">
                <button type="button" class="tombol tombol-garis" onclick="tutupModal('modalLogin')">← Kembali</button>
                <button type="submit" class="tombol">Masuk</button>
            </div>
        </form>

        <p>Belum punya akun?
            <a class="tautan" onclick="gantiModal('modalLogin', 'modalDaftar')">Daftar di sini</a>
        </p>
    </div>
</div>

<div class="modal" id="modalDaftar">
    <div class="modal-isi">
        <div class="modal-kepala">
            <h3>Daftar Akun</h3>
            <button class="tutup" onclick="tutupModal('modalDaftar')">&times;</button>
        </div>

        <form id="formDaftar">
            @csrf
            <label for="nama">Nama lengkap</label>
            <input type="text" id="nama" name="nama">
            <span class="salah" data-error="nama"></span>

            <label for="email">Email</label>
            <input type="email" id="email" name="email">
            <span class="salah" data-error="email"></span>

            <label for="password">Password (minimal 8 karakter)</label>
            <input type="password" id="password" name="password">
            <span class="salah" data-error="password"></span>

            <label for="konfirmasi_password">Ulangi password</label>
            <input type="password" id="konfirmasi_password" name="konfirmasi_password">
            <span class="salah" data-error="konfirmasi_password"></span>

            <div class="modal-kaki">
                <button type="button" class="tombol tombol-garis" onclick="tutupModal('modalDaftar')">← Kembali</button>
                <button type="submit" class="tombol">Daftar</button>
            </div>
        </form>

        <p>Sudah punya akun?
            <a class="tautan" onclick="gantiModal('modalDaftar', 'modalLogin')">Masuk di sini</a>
        </p>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const SUDAH_LOGIN = {{ Auth::check() ? 'true' : 'false' }};

    function ajukanAdopsi() {
        if (SUDAH_LOGIN) {
            return true;
        }
        tutupModal('modalDetail');
        const n = document.getElementById('notif-login');
        n.className = 'notif info-notif';
        n.textContent = 'Silakan masuk atau daftar dulu untuk mengajukan adopsi.';
        bukaModal('modalLogin');
        return false;
    }

    function detailKucing(id) {
        fetch(APP_URL + '/detail-kucing/' + id)
            .then(res => res.json())
            .then(k => {
                document.getElementById('d-nama').textContent = k.nama;
                document.getElementById('d-cerita').textContent = k.cerita;
                document.getElementById('d-kelamin').textContent = k.jenis_kelamin;
                document.getElementById('d-usia').textContent = k.usia;
                document.getElementById('d-warna').textContent = k.warna_bulu;
                document.getElementById('d-lokasi').textContent = k.lokasi;
                document.getElementById('d-kesehatan').textContent = k.kesehatan;
                document.getElementById('d-karakter').textContent = k.karakter;

                const foto = document.getElementById('d-foto');
                foto.textContent = '';
                if (k.foto) {
                    const img = document.createElement('img');
                    img.src = APP_URL + '/img/kucing/' + k.foto;
                    foto.appendChild(img);
                }

                document.getElementById('d-ajukan').href = APP_URL + '/member/ajukan/' + k.id;

                const tombolAjukan = document.getElementById('d-ajukan');
                if (k.kondisi === 'pemeriksaan') {
                    tombolAjukan.textContent = 'Sedang dalam pemeriksaan';
                    tombolAjukan.classList.add('nonaktif');
                    tombolAjukan.onclick = function () { return false; };
                } else {
                    tombolAjukan.textContent = 'Ajukan Adopsi';
                    tombolAjukan.classList.remove('nonaktif');
                    tombolAjukan.onclick = function () { return ajukanAdopsi(); };
                }
                bukaModal('modalDetail');
            })
            .catch(() => tampilNotif('Terjadi kesalahan pada server.', 'gagal'));
    }

    document.getElementById('formDaftar').addEventListener('submit', function (e) {
        e.preventDefault();
        document.querySelectorAll('.salah').forEach(s => s.textContent = '');

        fetch('{{ route('registerMember') }}', {
            method: 'POST',
            body: new FormData(this),
            headers: { 'Accept': 'application/json' }
        })
        .then(res => res.json().then(data => ({ status: res.status, data: data })))
        .then(hasil => {
            if (hasil.status === 422) {
                for (const kolom in hasil.data.errors) {
                    document.querySelector('[data-error="' + kolom + '"]').textContent = hasil.data.errors[kolom][0];
                }
            } else if (hasil.data.success) {
                this.reset();
                gantiModal('modalDaftar', 'modalLogin');
                const n = document.getElementById('notif-login');
                n.className = 'notif sukses';
                n.textContent = hasil.data.success;
            }
        });
    });
</script>
@endpush