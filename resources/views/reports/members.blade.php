@extends('templates.layoutApp')

@section('content')
<div class="app-content-header">
  <div class="container-fluid">
    <h1 class="mb-0 fs-3">Report Members</h1>
  </div>
</div>

<div class="app-content">
  <div class="container-fluid">
    <div class="card">
      <div class="card-header d-flex justify-content-between">
        <h3 class="card-title">Laporan Transaksi Member</h3>
        <button onclick="window.print()" class="btn btn-sm btn-outline-dark ms-auto">Print Laporan</button>
      </div>
      <div class="card-body table-responsive">
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>No</th>
              <th>Code</th>
              <th>Member Name</th>
              <th>Phone</th>
              <th>Jumlah Transaksi</th>
              <th>Total Belanja</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($members as $index => $member)
              <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $member->code }}</td>
                <td>{{ $member->name }}</td>
                <td>{{ $member->phone }}</td>
                <td>{{ $member->orders_count }}x</td>
                <td>Rp {{ number_format($member->orders_sum_total_price ?? 0, 0, ',', '.') }}</td>
              </tr>
            @empty
              <tr><td colspan="6" class="text-center">Belum ada data member.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection