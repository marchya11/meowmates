@extends('admin.layout.main')
@section('title', 'Edit Kucing')

@section('content')
<div class="form-admin form-lebar">
    @include('admin.kucing._form', [
        'aksi' => route('admin.master.kucing.update', $kucing->id),
        'method' => 'PUT',
        'tombol' => 'Simpan Perubahan',
    ])
</div>
@endsection