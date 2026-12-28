@extends('admin.layout.main')
@section('title', 'Kabar Kucing')

@section('content')
@php $filter = request('filter', ''); @endphp
<div class="wadah">
    <div class="bar-atas">
        <span>Kabar kondisi kucing dari adopter</span>
        <div>
            <a href="{{ route('admin.kabar.index') }}" class="btn-kecil {{ $filter == '' ? 'btn-aktif' : '' }}">Semua</a>
            <a href="{{ route('admin.kabar.index', ['filter' => 'belum']) }}" class="btn-kecil {{ $filter == 'belum' ? 'btn-aktif' : '' }}">Belum dibalas</a>
            <a href="{{ route('admin.kabar.index', ['filter' => 'sakit']) }}" class="btn-kecil {{ $filter == 'sakit' ? 'btn-aktif' : '' }}">Sakit</a>
        </div>
    </div>

    @if ($kabar->isEmpty())
        <div class="form-admin" style="max-width:none">
            <p>Belum ada kabar yang masuk.</p>
        </div>
    @else
        <table class="tabel">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Tanggal</th>
                    <th>Kucing</th>
                    <th>Adopter</th>
                    <th>Kondisi</th>
                    <th>Balasan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($kabar as $k)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $k->created_at->format('d-m-Y') }}</td>
                        <td>
                            @if ($k->kucing && $k->kucing->foto)
                                <img src="{{ asset('img/kucing/' . $k->kucing->foto) }}" alt="{{ $k->kucing->nama }}">
                            @endif
                            {{ $k->kucing->nama ?? '-' }}
                        </td>
                        <td>{{ $k->user->nama ?? '-' }}</td>
                        <td><span class="lencana kabar-{{ $k->kondisi }}">{{ $k->label_kondisi }}</span></td>
                        <td>{{ $k->balasan_admin ? 'Sudah dibalas' : 'Belum dibalas' }}</td>
                        <td><a href="{{ route('admin.kabar.show', $k->id) }}" class="btn-kecil">{{ $k->balasan_admin ? 'Lihat' : 'Balas' }}</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
