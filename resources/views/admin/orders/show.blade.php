@extends('layout.master')
@section('title','Detail Pesanan')
@section('content')
<div class="container">
  <h2>Pesanan #{{ $order->id }}</h2>
  <p>User: {{ $order->user->email ?? '-' }}</p>
  <p>Status: <strong>{{ $order->status }}</strong></p>
  <p>Total: Rp {{ number_format($order->total,0,',','.') }}</p>

  <h4>Items</h4>
  <table class="table">
    <thead><tr><th>No</th><th>Produk</th><th>Qty</th><th>Harga</th></tr></thead>
    <tbody>
      @foreach($order->items as $item)
      <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $item->barang ? $item->barang->nama : 'Produk dihapus' }}</td>
        <td>{{ $item->quantity }}</td>
        <td>Rp {{ number_format($item->price,0,',','.') }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>

  <h4>Aksi Admin</h4>
  {{-- Konfirmasi pembayaran --}}
  @if($order->payment_proof)
    <p>Bukti pembayaran: <a href="{{ Storage::url($order->payment_proof) }}" target="_blank">lihat</a></p>
    @if($order->status !== 'paid')
      <form action="{{ route('admin.orders.confirm',$order->id) }}" method="POST">
        @csrf
        <button class="btn btn-success">Konfirmasi Pembayaran</button>
      </form>
    @endif
  @else
    <p>Tidak ada bukti pembayaran.</p>
  @endif

  {{-- Update status --}}
  <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" class="mt-3">
    @csrf @method('PATCH')
    <div class="row">
      <div class="col-md-4">
        <select name="status" class="form-control">
          <option value="pending" {{ $order->status=='pending'?'selected':'' }}>Pending</option>
          <option value="paid" {{ $order->status=='paid'?'selected':'' }}>Paid</option>
          <option value="processing" {{ $order->status=='processing'?'selected':'' }}>Processing</option>
          <option value="shipped" {{ $order->status=='shipped'?'selected':'' }}>Shipped</option>
          <option value="completed" {{ $order->status=='completed'?'selected':'' }}>Completed</option>
          <option value="cancelled" {{ $order->status=='cancelled'?'selected':'' }}>Cancelled</option>
        </select>
      </div>
      <div class="col-md-2">
        <button class="btn btn-primary">Update Status</button>
      </div>
    </div>
  </form>

  <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary mt-3">Kembali</a>
</div>
@endsection
