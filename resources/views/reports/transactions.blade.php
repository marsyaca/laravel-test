@extends('templates.layoutApp')

@section('content')
<div class="app-content-header">
  <div class="container-fluid">
    <h1 class="mb-0 fs-3">Report Transactions</h1>
  </div>
</div>

<div class="app-content">
  <div class="container-fluid">
    <div class="card">
      <div class="card-header">
        <form method="GET" action="{{ url('reports/transactions') }}" class="row g-2 align-items-end">
          <div class="col-md-3">
            <label class="form-label">Dari Tanggal</label>
            <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
          </div>
          <div class="col-md-3">
            <label class="form-label">Sampai Tanggal</label>
            <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
          </div>
          <div class="col-md-4">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="{{ url('reports/transactions') }}" class="btn btn-secondary">Reset</a>
            <button type="button" onclick="window.print()" class="btn btn-outline-dark">Print</button>
          </div>
        </form>
      </div>
      <div class="card-body table-responsive">
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>No</th>
              <th>Invoice</th>
              <th>Tanggal</th>
              <th>Member</th>
              <th>Kasir</th>
              <th>Total</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($orders as $index => $order)
              <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $order->invoice }}</td>
                <td>{{ $order->created_at->format('d-m-Y H:i') }}</td>
                <td>{{ $order->member->name ?? 'Umum' }}</td>
                <td>{{ $order->user->name ?? 'Admin' }}</td>
                <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
              </tr>
            @empty
              <tr><td colspan="6" class="text-center">Tidak ada data transaksi.</td></tr>
            @endforelse
          </tbody>
          <tfoot>
            <tr>
              <th colspan="5" class="text-end">Total Pendapatan</th>
              <th>Rp {{ number_format($totalIncome, 0, ',', '.') }}</th>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection