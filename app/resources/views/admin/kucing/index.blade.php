@extends('admin.layout.main')
@section('title', 'Master Kucing')

@section('content')
<div class="bar-atas">
    <span>Total: <b>{{ $kucing->count() }}</b> kucing</span>
    <a href="{{ route('admin.master.kucing.create') }}" class="tombol">+ Tambah Kucing</a>
</div>

<table class="tabel">
    <thead>
        <tr>
            <th>#</th>
            <th>Foto</th>
            <th>Nama</th>
            <th>Jenis kelamin</th>
            <th>Usia</th>
            <th>Lokasi</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($kucing as $k)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    @if ($k->foto)
                        <img src="{{ asset('img/kucing/' . $k->foto) }}" alt="{{ $k->nama }}">
                    @else
                        -
                    @endif
                </td>
                <td>{{ $k->nama }}</td>
                <td>{{ $k->jenis_kelamin }}</td>
                <td>{{ $k->usia }}</td>
                <td>{{ $k->lokasi }}</td>
                <td>
                    <span class="lencana">{{ $k->label_status }}</span>
                    @if ($k->dalamPemeriksaan())
                        <span class="lencana kondisi-pemeriksaan">Dalam pemeriksaan</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('admin.master.kucing.show', $k->id) }}" class="btn-kecil">Detail</a>
                    <a href="{{ route('admin.master.kucing.edit', $k->id) }}" class="btn-kecil">Edit</a>
                    <form action="{{ route('admin.master.kucing.destroy', $k->id) }}" method="POST"
                          style="display:inline"
                          onsubmit="return confirm('Yakin ingin menghapus data kucing ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-kecil btn-bahaya">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="8">Belum ada data kucing.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection