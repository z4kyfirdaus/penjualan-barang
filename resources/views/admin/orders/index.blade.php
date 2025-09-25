@extends('layout.master')
@section('title','Daftar Pesanan')
@section('content')
<div class="container">
  <h2>Daftar Pesanan</h2>
  @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

  <table class="table">
    <thead>
      <tr><th>#</th><th>No.Order</th><th>User</th><th>Total</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr>
    </thead>
    <tbody>
    @foreach($orders as $order)
      <tr>
        <td>{{ $loop->iteration + ($orders->currentPage()-1)*$orders->perPage() }}</td>
        <td>{{ $order->id }}</td>
        <td>{{ $order->user ? $order->user->email : '-' }}</td>
        <td>Rp {{ number_format($order->total,0,',','.') }}</td>
        <td>{{ ucfirst($order->status) }}</td>
        <td>{{ $order->created_at->format('Y-m-d') }}</td>
        <td>
          <a href="{{ route('admin.orders.show',$order->id) }}" class="btn btn-sm btn-primary">Lihat</a>
          <form action="{{ route('admin.orders.destroy',$order->id) }}" method="POST" style="display:inline">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus pesanan?')">Hapus</button>
          </form>
        </td>
      </tr>
    @endforeach
    </tbody>
  </table>

  {{ $orders->links() }}
</div>
@endsection
