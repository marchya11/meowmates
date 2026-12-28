@extends('admin.layout.main')
@section('title', 'Notifikasi')

@section('content')
<div class="wadah">
    <div class="bar-atas">
        <span>Notifikasi terbaru</span>
        @if ($notifikasi->whereNull('dibaca_at')->count() > 0)
            <form action="{{ route('admin.notifikasi.bacaSemua') }}" method="POST">
                @csrf
                <button type="submit" class="btn-kecil">Tandai semua dibaca</button>
            </form>
        @endif
    </div>

    @forelse ($notifikasi as $n)
        <a href="{{ route('admin.notifikasi.baca', $n->id) }}" class="notif-item {{ $n->dibaca_at ? '' : 'baru' }}">
            <b>{{ $n->judul }}</b>
            <span>{{ $n->isi }}</span>
            <small>{{ $n->created_at->format('d-m-Y H:i') }}</small>
        </a>
    @empty
        <div class="form-admin" style="max-width:none">
            <p>Belum ada notifikasi.</p>
        </div>
    @endforelse
</div>
@endsection
