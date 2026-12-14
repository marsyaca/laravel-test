@extends('templates.layoutApp')

@push('style')
<link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/tabulator-tables@6.6.1/dist/css/tabulator_bootstrap5.min.css"
      crossorigin="anonymous"
    />
@endpush

@section('content')
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Members</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Members</li>
                  </ol>
                </nav>
              </div>
            </div>
          </div>
        </div>

        <div class="app-content">
          <div class="container-fluid">
            @if (session('success'))
              <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            @endif

            @if ($errors->any())
              <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                  @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            @endif

            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Data Members</h3>
                  </div>

                  <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                      <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#createMemberModal">
                          <i class="bi bi-plus-circle me-1" aria-hidden="true"></i>
                          Member
                        </button>
                        <button id="export-csv" type="button" class="btn btn-sm btn-outline-secondary">
                          <i class="bi bi-filetype-csv me-1" aria-hidden="true"></i>
                          Export CSV
                        </button>
                        <button id="export-json" type="button" class="btn btn-sm btn-outline-secondary">
                          <i class="bi bi-filetype-json me-1" aria-hidden="true"></i>
                          Export JSON
                        </button>
                        <button id="print-table" type="button" class="btn btn-sm btn-outline-secondary">
                          <i class="bi bi-printer me-1" aria-hidden="true"></i>
                          Print
                        </button>
                      </div>
                      <input type="text" id="table-filter" class="form-control form-control-sm w-25" placeholder="Filter rows...">
                    </div>

                    <div id="member-table" aria-label="Members"></div>
                    <div id="table-pagination" class="d-flex flex-wrap gap-2 justify-content-end mt-2"></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
@endsection

@section('modal')
    @include('members.modal')
@endsection

@push('script')
    <script
      src="https://cdn.jsdelivr.net/npm/tabulator-tables@6.6.1/dist/js/tabulator.min.js"
      crossorigin="anonymous"
    ></script>
    <script>
      document.addEventListener('DOMContentLoaded', () => {
        const table = new Tabulator("#member-table", {
            ajaxURL: "{{ route('members.api') }}",
            layout: 'fitColumns',
            filterMode: "local",
            pagination: "local",
            paginationElement: document.getElementById('table-pagination'),
            paginationSize: 10,
            paginationSizeSelector: true,
            movableColumns: true,
            columns: [
                {
                    title: 'ID',
                    field: 'id',
                    width: 70,
                    headerSort: true
                },
                {
                    title: 'Code',
                    field: 'code',
                    width: 120,
                },
                {
                    title: 'Member Name',
                    field: 'name',
                },
                {
                    title: 'Phone',
                    field: 'phone',
                    width: 150,
                },
                {
                    title: 'Address',
                    field: 'address',
                },
                {
                    title: 'Aksi',
                    field: 'id',
                    formatter: function(cell) {
                        var id = cell.getValue();
                        var editUrl = "{{ url('members') }}/" + id + "/edit";

                        return `
                            <a href="${editUrl}" class="btn btn-sm btn-success">Edit</a>
                            <button onclick="deleteMember(${id})" class="btn btn-sm btn-danger">Hapus</button>`;
                    },
                    headerSort: false,
                    borderless: true,
                    width: 180,
                    hozAlign: 'center',
                },
            ],
        });

        table.on('renderComplete', () => {
            document.querySelectorAll('#table-pagination button').forEach((button) => {
                button.classList.add('btn', 'btn-sm', 'btn-outline-secondary');
            });
        });

        document.getElementById('table-filter').addEventListener('input', (e) => {
            const value = e.target.value;
            if (value) {
                table.setFilter([{ field: 'name', type: 'like', value: value }]);
            } else {
                table.clearFilter();
            }
        });

        document.getElementById('export-csv').addEventListener('click', () => table.download('csv', 'members.csv'));
        document.getElementById('export-json').addEventListener('click', () => table.download('json', 'members.json'));
        document.getElementById('print-table').addEventListener('click', () => table.print(false, true));
      });

      function deleteMember(id) {
          if (confirm('Yakin ingin menghapus member ini?')) {
              fetch("{{ url('members') }}/" + id, {
                  method: 'DELETE',
                  headers: {
                      'X-CSRF-TOKEN': '{{ csrf_token() }}',
                      'Accept': 'application/json'
                  }
              })
              .then(response => response.json())
              .then(data => {
                  if (data.success) {
                      location.reload();
                  }
              })
              .catch(error => console.error('Error:', error));
          }
      }
    </script>
@endpush