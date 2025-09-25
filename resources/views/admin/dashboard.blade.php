@extends('layout.master')

@section('title', 'Dashboard Admin')

@section('content')
<div class="row">

  <!-- User Card -->
  <div class="col-lg-4 col-md-6">
    <div class="card info-card">
      <div class="card-body">
        <h5 class="card-title">Total User</h5>
        <div class="d-flex align-items-center">
          <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-primary text-white">
            <i class="bi bi-people"></i>
          </div>
          <div class="ps-3">
            <h6>{{ $users }}</h6>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Member Card -->
  <div class="col-lg-4 col-md-6">
    <div class="card info-card">
      <div class="card-body">
        <h5 class="card-title">Total Member</h5>
        <div class="d-flex align-items-center">
          <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-success text-white">
            <i class="bi bi-person-check"></i>
          </div>
          <div class="ps-3">
            <h6>{{ $members }}</h6>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Barang Card -->
  <div class="col-lg-4 col-md-6">
    <div class="card info-card">
      <div class="card-body">
        <h5 class="card-title">Total Barang</h5>
        <div class="d-flex align-items-center">
          <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-warning text-white">
            <i class="bi bi-box"></i>
          </div>
          <div class="ps-3">
            <h6>{{ $barangs }}</h6>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h5>Total Pesanan</h5>
                <h3>{{ $totalOrders }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h5>Pending</h5>
                <h3>{{ $pendingOrders }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h5>Selesai</h5>
                <h3>{{ $completedOrders }}</h3>
            </div>
        </div>
    </div>
</div>

{{-- Daftar pesanan terbaru --}}
<div class="card mt-4 shadow-sm">
    <div class="card-header">
        <h5>Pesanan Terbaru</h5>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($latestOrders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->user->name ?? '-' }}</td>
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
