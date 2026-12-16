@extends('admin.layout.main')
@section('title', 'Tambah Kucing')

@section('content')
<div class="form-admin form-lebar">
    @include('admin.kucing._form', [
        'aksi' => route('admin.master.kucing.store'),
        'method' => 'POST',
        'tombol' => 'Simpan',
    ])
</div>
@endsection