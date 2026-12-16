@extends('admin.layout.main')
@section('title', 'Detail User')

@section('content')
<div class="form-admin">
    <img src="{{ asset('storage/' . $user->image) }}" class="preview" alt="{{ $user->nama }}">
    <h2 style="margin-top:0">{{ $user->nama }}</h2>

    <div class="detail-baris"><span>Email</span><b>{{ $user->email }}</b></div>
    <div class="detail-baris"><span>No. HP</span><b>{{ $user->no_hp ?: '-' }}</b></div>
    <div class="detail-baris"><span>Alamat</span><b>{{ $user->alamat ?: '-' }}</b></div>
    <div class="detail-baris"><span>Role</span><b>{{ $user->role_id == 1 ? 'Administrator' : 'Adopter' }}</b></div>
    <div class="detail-baris"><span>Status</span><b>{{ $user->is_active ? 'Aktif' : 'Tidak aktif' }}</b></div>
    <div class="detail-baris"><span>Terdaftar</span><b>{{ $user->created_at->format('d-m-Y') }}</b></div>

    <div class="baris">
        <a href="{{ route('admin.master.user.index') }}" class="tombol tombol-garis">← Kembali</a>
        <a href="{{ route('admin.master.user.edit', $user->id) }}" class="tombol">Edit</a>
    </div>
</div>
@endsection