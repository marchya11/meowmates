@extends('member.layout.main')
@section('title', 'Notifikasi')

@section('content')
<div class="wadah">
    <h2 class="judul">Notifikasi</h2>

    @if ($notifikasi->whereNull('dibaca_at')->count() > 0)
        <form action="{{ route('member.notifikasi.bacaSemua') }}" method="POST" style="margin-bottom:16px">
            @csrf
            <button type="submit" class="btn-kecil">Tandai semua dibaca</button>
        </form>
    @endif

    @forelse ($notifikasi as $n)
        <a href="{{ route('member.notifikasi.baca', $n->id) }}" class="notif-item {{ $n->dibaca_at ? '' : 'baru' }}">
            <b>{{ $n->judul }}</b>
            <span>{{ $n->isi }}</span>
            <small>{{ $n->created_at->format('d-m-Y H:i') }}</small>
        </a>
    @empty
        <div class="form-admin" style="max-width:none">
            <p>Belum ada notifikasi.</p>
        </div>
    @endforelse

    <div class="aksi-bawah">
        <a href="{{ route('member.index') }}" class="tombol tombol-garis">← Kembali</a>
    </div>
</div>
@endsection
