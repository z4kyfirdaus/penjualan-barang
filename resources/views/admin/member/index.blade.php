@extends('layout.master')

@section('content')
<div class="container mt-4">
    <h2>Daftar Member</h2>
    <a href="{{ route('admin.member.create') }}" class="btn btn-primary mb-3">+ Tambah Member</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>User</th>
                <th>Nama</th>
                <th>Level</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($members as $member)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $member->user ? $member->user->email : '-' }}</td>
                    <td>{{ $member->nama }}</td>
                    <td>{{ $member->level }}</td>
                    <td>
                        <a href="{{ route('admin.member.edit', $member->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('admin.member.destroy', $member->id) }}" method="POST" style="display:inline-block;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus member ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">Belum ada member</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
