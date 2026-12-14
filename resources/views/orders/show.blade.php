@extends('templates.layoutApp')

@section('content')
<div class="app-content-header">
  <div class="container-fluid">
    <h1 class="mb-0 fs-3">Detail Transaksi</h1>
  </div>
</div>

<div class="app-content">
  <div class="container-fluid">
    @if (session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
      <div class="card-header d-flex justify-content-between">
        <h3 class="card-title">Invoice: <strong>{{ $order->invoice }}</strong></h3>
        <button onclick="window.print()" class="btn btn-sm btn-secondary ms-auto">Cetak Struk</button>
      </div>
      <div class="card-body">
        <p><strong>Tanggal:</strong> {{ $order->created_at->format('d-m-Y H:i') }}</p>
        <p><strong>Member:</strong> {{ $order->member->name ?? 'Pelanggan Umum' }}</p>
        <p><strong>Kasir:</strong> {{ $order->user->name ?? 'Admin' }}</p>

        <table class="table table-bordered mt-3">
          <thead>
            <tr>
              <th>Produk</th>
              <th>Harga</th>
              <th>Qty</th>
              <th>Subtotal</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($order->items as $item)
              <tr>
                <td>{{ $item->product_name }}</td>
                <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                <td>{{ $item->qty }}</td>
                <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
              </tr>
            @endforeach
          </tbody>
          <tfoot>
            <tr>
              <th colspan="3" class="text-end">Total</th>
              <th>Rp {{ number_format($order->total_price, 0, ',', '.') }}</th>
            </tr>
            <tr>
              <th colspan="3" class="text-end">Bayar</th>
              <td>Rp {{ number_format($order->paid_amount, 0, ',', '.') }}</td>
            </tr>
            <tr>
              <th colspan="3" class="text-end">Kembalian</th>
              <td>Rp {{ number_format($order->change_amount, 0, ',', '.') }}</td>
            </tr>
          </tfoot>
        </table>
      </div>
      <div class="card-footer">
        <a href="{{ url('orders') }}" class="btn btn-primary">Transaksi Baru</a>
        <a href="{{ url('history') }}" class="btn btn-secondary">Ke History</a>
      </div>
    </div>
  </div>
</div>
@endsection