<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Adopsi {{ $periode }}</title>
    <style>
        @include('pdf._font')

        body { font-size: 12px; color: #181C14; }
        .kop { border-bottom: 3px solid #3C3D37; padding-bottom: 10px; margin-bottom: 16px; }
        .kop h1 { margin: 0; font-size: 24px; color: #3C3D37; }
        .kop p { margin: 2px 0; color: #6B6B60; font-size: 11px; }
        h2 { text-align: center; font-size: 16px; margin: 0 0 4px; }
        .periode { text-align: center; margin-bottom: 16px; color: #6B6B60; }
        table.ringkas { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        table.ringkas td { border: 1px solid #D5C6AC; padding: 8px; text-align: center; width: 33%; }
        table.ringkas b { font-size: 18px; display: block; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background: #ECDFCC; padding: 6px 8px; text-align: left; border: 1px solid #D5C6AC; }
        table.data td { padding: 6px 8px; border: 1px solid #D5C6AC; vertical-align: top; }
        .kaki { margin-top: 20px; font-size: 10px; color: #6B6B60; text-align: center; }
    </style>
</head>
<body>

    <div class="kop">
        <h1>MeowMates.</h1>
        <p>Website Adopsi Kucing Terlantar</p>
    </div>

    <h2>LAPORAN PENGADOPSI BULANAN</h2>
    <div class="periode">Periode: <b>{{ $periode }}</b></div>

    <table class="ringkas">
        <tr>
            <td><b>{{ $ringkasan['selesai'] }}</b>Adopsi selesai</td>
            <td><b>{{ $ringkasan['adopter_unik'] }}</b>Pengadopsi</td>
            <td><b>{{ $ringkasan['pengajuan_masuk'] }}</b>Pengajuan masuk</td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Pengadopsi</th>
                <th>Email</th>
                <th>No. HP</th>
                <th>Kucing</th>
                <th>Serah terima</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pengadopsi as $p)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $p->kode }}</td>
                    <td>{{ $p->user->nama ?? '-' }}</td>
                    <td>{{ $p->user->email ?? '-' }}</td>
                    <td>{{ $p->no_hp }}</td>
                    <td>{{ $p->kucing->nama ?? '-' }}</td>
                    <td>{{ optional($p->diserahkan_at)->format('d-m-Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="7" style="text-align:center">Belum ada adopsi yang selesai pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="kaki">Dicetak pada {{ now()->format('d-m-Y H:i') }}</div>

</body>
</html>
