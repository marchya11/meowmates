@extends('admin.layout.main')
@section('title', 'Edit User')

@section('content')
<div class="form-admin">
    @include('admin.user._form', [
        'aksi' => route('admin.master.user.update', $user->id),
        'method' => 'PUT',
        'tombol' => 'Simpan Perubahan',
    ])
</div>
@endsection