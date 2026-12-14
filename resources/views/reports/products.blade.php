@extends('templates.layoutApp')

@section('content')
<div class="app-content-header">
  <div class="container-fluid">
    <h1 class="mb-0 fs-3">Report Products</h1>
  </div>
</div>

<div class="app-content">
  <div class="container-fluid">
    <div class="card">
      <div class="card-header d-flex justify-content-between">
        <h3 class="card-title">Laporan Stok & Nilai Produk</h3>
        <button onclick="window.print()" class="btn btn-sm btn-outline-dark ms-auto">Print Laporan</button>
      </div>
      <div class="card-body table-responsive">
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>No</th>
              <th>Product Name</th>
              <th>Price</th>
              <th>Stock</th>
              <th>Total Value</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($products as $index => $product)
              <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $product->name }}</td>
                <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                <td>{{ $product->stock }}</td>
                <td>Rp {{ number_format($product->price * $product->stock, 0, ',', '.') }}</td>
              </tr>
            @endforeach
          </tbody>
          <tfoot>
            <tr>
              <th colspan="4" class="text-end">Total Nilai Aset Stok</th>
              <th>Rp {{ number_format($totalAsset, 0, ',', '.') }}</th>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection