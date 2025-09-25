@extends('layout.master')

@section('content')
<div class="container mt-4">
    <h2>Edit Barang</h2>
    <form action="{{ route('admin.barang.update', $barang->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label for="nama" class="form-label">Nama Barang</label>
            <input type="text" name="nama" class="form-control" value="{{ $barang->nama }}" required>
        </div>
        <div class="mb-3">
            <label for="jumlah" class="form-label">Jumlah</label>
            <input type="number" name="jumlah" class="form-control" value="{{ $barang->jumlah }}" required>
        </div>
        <div class="mb-3">
            <label for="harga" class="form-label">Harga</label>
            <input type="number" name="harga" class="form-control" value="{{ $barang->harga }}" required>
        </div>
        <div class="mb-3">
            <label for="ket" class="form-label">Keterangan</label>
            <textarea name="ket" class="form-control">{{ $barang->ket }}</textarea>
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('admin.barang.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
