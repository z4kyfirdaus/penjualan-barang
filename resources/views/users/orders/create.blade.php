@extends('layout.master')

@section('title','Buat Pesanan')
@section('content')
<div class="container">
  <h3>Buat Pesanan (Custom Box)</h3>

  <form action="{{ route('users.orders.store') }}" method="POST">
    @csrf

    <div class="mb-3">
      <label>Produk</label>
      <select name="barang_id" class="form-control" required>
        <option value="">-- Pilih Produk --</option>
        @foreach($barangs as $b)
          <option value="{{ $b->id }}" data-price="{{ $b->harga }}">{{ $b->nama }} — Rp {{ number_format($b->harga,0,',','.') }}</option>
        @endforeach
      </select>
    </div>

    <div class="mb-3">
      <label>Jumlah</label>
      <input type="number" name="quantity" value="1" min="1" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Custom (opsional)</label>
      <textarea name="custom_text" class="form-control" placeholder="Contoh: warna, ukuran, teks di box"></textarea>
    </div>

    <div class="mb-3">
      <label>Alamat Pengiriman (opsional)</label>
      <textarea name="shipping_address" class="form-control"></textarea>
    </div>

    <button class="btn btn-primary">Buat Pesanan</button>
  </form>
</div>
@endsection
