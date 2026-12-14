@extends('templates.layoutApp')

@section('content')
<div class="app-content-header">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6">
        <h1 class="mb-0 fs-3">Dashboard</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
          <li class="breadcrumb-item"><a href="#">Home</a></li>
          <li class="breadcrumb-item active">Dashboard</li>
        </ol>
      </div>
    </div>
  </div>
</div>

<div class="app-content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-lg-3 col-6">
        <div class="small-box text-bg-primary">
          <div class="inner">
            <h3>{{ $totalProducts }}</h3>
            <p>Total Products</p>
          </div>
          <a href="{{ url('products') }}" class="small-box-footer link-light">More info <i class="bi bi-arrow-right-circle"></i></a>
        </div>
      </div>

      <div class="col-lg-3 col-6">
        <div class="small-box text-bg-success">
          <div class="inner">
            <h3>{{ $totalOrders }}</h3>
            <p>Total Transactions</p>
          </div>
          <a href="{{ url('history') }}" class="small-box-footer link-light">More info <i class="bi bi-arrow-right-circle"></i></a>
        </div>
      </div>

      <div class="col-lg-3 col-6">
        <div class="small-box text-bg-warning">
          <div class="inner">
            <h3>{{ $totalMembers }}</h3>
            <p>Total Members</p>
          </div>
          <a href="{{ url('members') }}" class="small-box-footer link-dark">More info <i class="bi bi-arrow-right-circle"></i></a>
        </div>
      </div>

      <div class="col-lg-3 col-6">
        <div class="small-box text-bg-danger">
          <div class="inner">
            <h3>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
            <p>Total Revenue</p>
          </div>
          <a href="{{ url('reports/transactions') }}" class="small-box-footer link-light">More info <i class="bi bi-arrow-right-circle"></i></a>
        </div>
      </div>
    </div>

    <div class="card mt-3">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">Transaksi Terbaru</h3>
        <a href="{{ url('orders') }}" class="btn btn-sm btn-primary ms-auto">+ Transaksi Baru</a>
      </div>
      <div class="card-body table-responsive">
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>Invoice</th>
              <th>Member</th>
              <th>Total</th>
              <th>Tanggal</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($recentOrders as $order)
              <tr>
                <td>{{ $order->invoice }}</td>
                <td>{{ $order->member->name ?? 'Umum' }}</td>
                <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                <td><a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-info">Detail</a></td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="text-center">Belum ada transaksi.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection