@extends('layout.master')
@section('title','Detail Pesanan')
@section('content')
<div class="container">
  <h3>Pesanan #{{ $order->id }}</h3>

  <p>Status: <strong>{{ ucfirst($order->status) }}</strong></p>
  <p>Total: Rp {{ number_format($order->total,0,',','.') }}</p>

  <h5>Produk</h5>
  <ul>
    @foreach($order->items as $item)
      <li>{{ $item->barang->nama ?? 'Produk dihapus' }} — qty: {{ $item->quantity }} — Rp {{ number_format($item->price,0,',','.') }}</li>
    @endforeach
  </ul>

  <h5>Desain (opsional)</h5>
  @if($order->design)
    <p><a href="{{ asset('storage/'.$order->design) }}" target="_blank">Lihat desain</a></p>
  @else
    <form action="{{ route('users.orders.upload_design', $order->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="mb-3">
        <label>Upload desain (jpg/png/pdf)</label>
        <input type="file" name="design" class="form-control" required>
      </div>
      <button class="btn btn-sm btn-primary">Upload Desain</button>
    </form>
  @endif

  <h5 class="mt-3">Pembayaran</h5>
  @if($order->payment_proof)
    <p>Bukti pembayaran: <a href="{{ asset('storage/'.$order->payment_proof) }}" target="_blank">lihat</a></p>
    <p>Status pembayaran: {{ $order->status }}</p>
  @else
    <p>Instruksi pembayaran: transfer ke Bank A / BCA ... (tulis instruksi bank kamu)</p>
    <form action="{{ route('users.orders.upload_payment', $order->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="mb-3">
        <label>Upload bukti pembayaran (jpg/png/pdf)</label>
        <input type="file" name="payment_proof" class="form-control" required>
      </div>
      <button class="btn btn-success">Upload Bukti Pembayaran</button>
    </form>
  @endif

  <a href="{{ route('users.orders.index') }}" class="btn btn-secondary mt-3">Kembali</a>
</div>
@endsection
