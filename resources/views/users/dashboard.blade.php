@extends('layout.master')

@section('title', 'Dashboard User')

@section('content')
<div class="row">

  <!-- Barang Card -->
  <div class="col-lg-6 col-md-12">
    <div class="card info-card">
      <div class="card-body">
        <h5 class="card-title">Total Barang</h5>
        <div class="d-flex align-items-center">
          <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-info text-white">
            <i class="bi bi-box"></i>
          </div>
          <div class="ps-3">
            <h6>{{ $barangs }}</h6>
          </div>
        </div>
      </div>
    </div>
  </div>
<div class="card mt-4 shadow-sm">
    <div class="card-header">
        <h5>Pesanan Saya</h5>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($myOrders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ ucfirst($order->status) }}</td>
                    <td>{{ $order->created_at->format('d-m-Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

</div>
@endsection
