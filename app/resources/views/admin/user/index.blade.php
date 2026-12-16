@extends('admin.layout.main')
@section('title', 'Master User')

@section('content')
<div class="bar-atas">
    <span>Total: <b>{{ $users->count() }}</b> user</span>
    <a href="{{ route('admin.master.user.create') }}" class="tombol">+ Tambah User</a>
</div>

<table class="tabel">
    <thead>
        <tr>
            <th>#</th>
            <th>Foto</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Role</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($users as $u)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td><img src="{{ asset('storage/' . $u->image) }}" class="bulat" alt="{{ $u->nama }}"></td>
                <td>{{ $u->nama }}</td>
                <td>{{ $u->email }}</td>
                <td><span class="lencana">{{ $u->role_id == 1 ? 'Administrator' : 'Adopter' }}</span></td>
                <td>
                    @if ($u->is_active)
                        <span class="lencana">Aktif</span>
                    @else
                        <span class="lencana lencana-merah">Tidak aktif</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('admin.master.user.show', $u->id) }}" class="btn-kecil">Detail</a>
                    <a href="{{ route('admin.master.user.edit', $u->id) }}" class="btn-kecil">Edit</a>

                    <form action="{{ route('admin.master.user.resetPassword', $u->id) }}" method="POST"
                          style="display:inline"
                          onsubmit="return confirm('Reset password {{ $u->nama }} menjadi: password ?')">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn-kecil">Reset Password</button>
                    </form>

                    @if ($u->id != Auth::id())
                        <form action="{{ route('admin.master.user.destroy', $u->id) }}" method="POST"
                              style="display:inline"
                              onsubmit="return confirm('Yakin ingin menghapus user {{ $u->nama }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-kecil btn-bahaya">Hapus</button>
                        </form>
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection