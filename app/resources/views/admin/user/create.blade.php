@extends('admin.layout.main')
@section('title', 'Tambah User')

@section('content')
<div class="form-admin">
    @include('admin.user._form', [
        'aksi' => route('admin.master.user.store'),
        'method' => 'POST',
        'tombol' => 'Simpan',
    ])
</div>
@endsection