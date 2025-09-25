@extends('layout.master')
@section('title','Riwayat Pesanan')
@section('content')
<div class="container">
  <h3>Riwayat Pesanan</h3>

  @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

  <table class="table">
    <thead><tr><th>No</th><th>No.Order</th><th>Total</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr></thead>
    <tbody>
      @forelse($orders as $o)
      <tr>
        <td>{{ $loop->iteration }}</td>
        <td>#{{ $o->id }}</td>
        <td>Rp {{ number_format($o->total,0,',','.') }}</td>
        <td>{{ ucfirst($o->status) }}</td>
        <td>{{ $o->created_at->format('Y-m-d') }}</td>
        <td><a href="{{ route('users.orders.show', $o->id) }}" class="btn btn-sm btn-primary">Lihat</a></td>
      </tr>
      @empty
      <tr><td colspan="6" class="text-center">Belum ada pesanan</td></tr>
      @endforelse
    </tbody>
  </table>

  {{ $orders->links() }}
</div>
@endsection
