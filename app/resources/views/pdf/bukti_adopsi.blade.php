<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bukti Adopsi {{ $pengajuan->kode }}</title>
    <style>
        @include('pdf._font')

        body { font-size: 12px; color: #181C14; }
        .kop { border-bottom: 3px solid #3C3D37; padding-bottom: 10px; margin-bottom: 18px; }
        .kop h1 { margin: 0; font-size: 24px; color: #3C3D37; }
        .kop p { margin: 2px 0; color: #6B6B60; font-size: 11px; }
        h2 { text-align: center; font-size: 16px; margin: 0 0 4px; }
        .kode { text-align: center; margin-bottom: 18px; color: #6B6B60; }
        .judul-bagian { background: #ECDFCC; padding: 6px 8px; }
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        table.data td { padding: 4px 8px; border-bottom: 1px solid #D5C6AC; vertical-align: top; }
        table.data td.label { width: 32%; color: #6B6B60; }
        .foto { border: 1px solid #D5C6AC; }
        ol { margin: 6px 0 16px 18px; padding: 0; }
        ol li { margin-bottom: 4px; }
        table.ttd { width: 100%; margin-top: 16px; text-align: center; }
        table.ttd td { width: 50%; }
        .garis { margin-top: 50px; border-top: 1px solid #181C14; width: 70%; margin-left: 15%; padding-top: 4px; }
        .kaki { margin-top: 12px; font-size: 10px; color: #6B6B60; text-align: center; }
    </style>
</head>
<body>

    <div class="kop">
        <h1>MeowMates.</h1>
        <p>Website Adopsi Kucing Terlantar</p>
    </div>

    <h2>BUKTI PERSETUJUAN ADOPSI</h2>
    <div class="kode">Kode pengajuan: <b>{{ $pengajuan->kode }}</b></div>

    <div class="judul-bagian">Data Kucing</div>
    <table class="data">
        <tr>
            <td class="label" style="width:150px;">
                @php
                    $fotoPath = $pengajuan->kucing->foto
                        ? public_path('img/kucing/' . $pengajuan->kucing->foto)
                        : null;
                @endphp
                @if ($fotoPath && file_exists($fotoPath))
                    <img src="{{ $fotoPath }}" class="foto" width="130" alt="Foto kucing">
                @endif
            </td>
            <td>
                <table class="data" style="margin:0;">
                    <tr><td class="label">Nama</td><td><b>{{ $pengajuan->kucing->nama }}</b></td></tr>
                    <tr><td class="label">Jenis kelamin</td><td>{{ $pengajuan->kucing->jenis_kelamin }}</td></tr>
                    <tr><td class="label">Perkiraan usia</td><td>{{ $pengajuan->kucing->usia }}</td></tr>
                    <tr><td class="label">Warna bulu</td><td>{{ $pengajuan->kucing->warna_bulu }}</td></tr>
                    <tr><td class="label">Kesehatan</td><td>{{ $pengajuan->kucing->kesehatan }}</td></tr>
                </table>
            </td>
        </tr>
    </table>

    <div class="judul-bagian">Data Pemohon</div>
    <table class="data">
        <tr><td class="label">Nama</td><td>{{ $pengajuan->user->nama }}</td></tr>
        <tr><td class="label">Email</td><td>{{ $pengajuan->user->email }}</td></tr>
        <tr><td class="label">No. HP</td><td>{{ $pengajuan->no_hp }}</td></tr>
        <tr><td class="label">Alamat</td><td>{{ $pengajuan->alamat }}</td></tr>
        <tr><td class="label">Tempat tinggal</td><td>{{ $pengajuan->jenis_tempat }}</td></tr>
        <tr><td class="label">Tanggal pengajuan</td><td>{{ $pengajuan->created_at->format('d-m-Y') }}</td></tr>
        @if ($pengajuan->tanggal_serah_terima)
            <tr><td class="label">Jadwal serah terima</td><td><b>{{ $pengajuan->tanggal_serah_terima->format('d-m-Y') }}</b></td></tr>
        @endif
        <tr><td class="label">Status</td><td>{{ $pengajuan->label_status }}</td></tr>
        @if ($pengajuan->catatan_admin)
            <tr><td class="label">Catatan admin</td><td>{{ $pengajuan->catatan_admin }}</td></tr>
        @endif
    </table>

    <div class="judul-bagian">Ketentuan</div>
    <ol>
        <li>Bukti ini dibawa bersama identitas diri asli saat serah terima kucing.</li>
        <li>Kucing tidak boleh dijual, ditelantarkan, atau dipindahtangankan.</li>
        <li>Pemohon bersedia diverifikasi dan mengirim kabar berkala tentang kondisi kucing.</li>
    </ol>

    <table class="ttd">
        <tr>
            <td>Pemohon<div class="garis">{{ $pengajuan->user->nama }}</div></td>
            <td>Admin MeowMates.<div class="garis">&nbsp;</div></td>
        </tr>
    </table>

    <div class="kaki">Dicetak pada {{ now()->format('d-m-Y H:i') }}</div>

</body>
</html>