@extends('layout.master')

@section('content')
<div class="container mt-4">
    <h2>Edit Member</h2>
    <form action="{{ route('admin.member.update', $member->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label for="user_id" class="form-label">User</label>
            <select name="user_id" class="form-control" required>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ $member->user_id == $user->id ? 'selected' : '' }}>
                        {{ $user->email }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="nama" class="form-label">Nama Member</label>
            <input type="text" name="nama" class="form-control" value="{{ $member->nama }}" required>
        </div>
        <div class="mb-3">
            <label for="level" class="form-label">Level</label>
            <input type="text" name="level" class="form-control" value="{{ $member->level }}" required>
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('admin.member.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
