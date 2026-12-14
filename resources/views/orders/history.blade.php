@extends('templates.layoutApp')

@push('style')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tabulator-tables@6.6.1/dist/css/tabulator_bootstrap5.min.css" crossorigin="anonymous" />
@endpush

@section('content')
<div class="app-content-header">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6">
        <h1 class="mb-0 fs-3">Transaction History</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
          <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Home</a></li>
          <li class="breadcrumb-item active">History</li>
        </ol>
      </div>
    </div>
  </div>
</div>

<div class="app-content">
  <div class="container-fluid">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Riwayat Transaksi</h3>
      </div>
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <div class="d-flex gap-2">
            <a href="{{ url('orders') }}" class="btn btn-sm btn-primary">+ Order Baru</a>
            <button id="export-csv" type="button" class="btn btn-sm btn-outline-secondary">Export CSV</button>
            <button id="print-table" type="button" class="btn btn-sm btn-outline-secondary">Print</button>
          </div>
          <input type="text" id="table-filter" class="form-control form-control-sm w-25" placeholder="Cari invoice...">
        </div>
        <div id="history-table"></div>
        <div id="table-pagination" class="d-flex flex-wrap gap-2 justify-content-end mt-2"></div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('script')
<script src="https://cdn.jsdelivr.net/npm/tabulator-tables@6.6.1/dist/js/tabulator.min.js" crossorigin="anonymous"></script>
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const table = new Tabulator("#history-table", {
      ajaxURL: "{{ route('orders.api') }}",
      layout: 'fitColumns',
      pagination: "local",
      paginationElement: document.getElementById('table-pagination'),
      paginationSize: 10,
      columns: [
        { title: 'Invoice', field: 'invoice' },
        { title: 'Member', field: 'member_name' },
        { title: 'Kasir', field: 'cashier_name' },
        { title: 'Total', field: 'total_price' },
        { title: 'Tanggal', field: 'created_at' },
        {
          title: 'Aksi',
          field: 'id',
          hozAlign: 'center',
          headerSort: false,
          formatter: function(cell) {
            const id = cell.getValue();
            return `
              <a href="{{ url('orders') }}/${id}" class="btn btn-sm btn-info">Struk</a>
              <button onclick="deleteOrder(${id})" class="btn btn-sm btn-danger">Hapus</button>
            `;
          }
        }
      ]
    });

    document.getElementById('table-filter').addEventListener('input', (e) => {
      const val = e.target.value;
      val ? table.setFilter([{ field: 'invoice', type: 'like', value: val }]) : table.clearFilter();
    });

    document.getElementById('export-csv').addEventListener('click', () => table.download('csv', 'history-orders.csv'));
    document.getElementById('print-table').addEventListener('click', () => table.print(false, true));
  });

  function deleteOrder(id) {
    if (confirm('Yakin ingin menghapus transaksi ini?')) {
      fetch("{{ url('orders') }}/" + id, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
      }).then(res => res.json()).then(data => { if (data.success) location.reload(); });
    }
  }
</script>
@endpush