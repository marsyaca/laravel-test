@extends('templates.layoutApp')

@section('content')
<div class="app-content-header">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6">
        <h1 class="mb-0 fs-3">Order / Kasir</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
          <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Home</a></li>
          <li class="breadcrumb-item active">Order</li>
        </ol>
      </div>
    </div>
  </div>
</div>

<div class="app-content">
  <div class="container-fluid">
    @if ($errors->any())
      <div class="alert alert-danger alert-dismissible fade show">
        <ul class="mb-0">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    @endif

    <div class="row">
      <!-- Daftar Produk -->
      <div class="col-md-7">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Pilih Produk</h3>
          </div>
          <div class="card-body">
            <input type="text" id="search-product" class="form-control mb-3" placeholder="Cari nama produk...">
            <div class="table-responsive" style="max-height: 450px;">
              <table class="table table-bordered table-hover" id="product-list-table">
                <thead>
                  <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($products as $product)
                    <tr>
                      <td class="prod-name">{{ $product->name }}</td>
                      <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                      <td>{{ $product->stock }}</td>
                      <td>
                        <button type="button" class="btn btn-sm btn-primary"
                          onclick="addToCart({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->price }}, {{ $product->stock }})">
                          + Tambah
                        </button>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- Keranjang Belanja -->
      <div class="col-md-5">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Keranjang Belanja</h3>
          </div>
          <form method="POST" action="{{ route('orders.store') }}">
            @csrf
            <div class="card-body">
              <div class="mb-3">
                <label for="member_id" class="form-label">Member (Opsional)</label>
                <select name="member_id" id="member_id" class="form-select">
                  <option value="">-- Pelanggan Umum --</option>
                  @foreach ($members as $member)
                    <option value="{{ $member->id }}">{{ $member->code }} - {{ $member->name }}</option>
                  @endforeach
                </select>
              </div>

              <table class="table table-sm table-bordered">
                <thead>
                  <tr>
                    <th>Item</th>
                    <th width="80">Qty</th>
                    <th>Subtotal</th>
                    <th></th>
                  </tr>
                </thead>
                <tbody id="cart-body">
                  <tr id="empty-cart"><td colspan="4" class="text-center text-muted">Keranjang kosong</td></tr>
                </tbody>
              </table>

              <div class="mb-2 d-flex justify-content-between fs-5 fw-bold">
                <span>Total:</span>
                <span id="total-display">Rp 0</span>
              </div>

              <div class="mb-3">
                <label for="paid_amount" class="form-label">Jumlah Bayar (Rp)</label>
                <input type="number" name="paid_amount" id="paid_amount" class="form-control" required min="0">
              </div>

              <div class="mb-2 d-flex justify-content-between">
                <span>Kembalian:</span>
                <span id="change-display" class="fw-bold text-success">Rp 0</span>
              </div>
            </div>
            <div class="card-footer">
              <button type="submit" class="btn btn-success w-100">Proses Pembayaran</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('script')
<script>
  let cart = [];

  function formatRupiah(num) {
    return 'Rp ' + Number(num).toLocaleString('id-ID');
  }

  function addToCart(id, name, price, maxStock) {
    const existing = cart.find(item => item.product_id === id);
    if (existing) {
      if (existing.qty < maxStock) {
        existing.qty++;
      } else {
        alert('Stok maksimal tercapai!');
      }
    } else {
      cart.push({ product_id: id, name: name, price: price, qty: 1, maxStock: maxStock });
    }
    renderCart();
  }

  function updateQty(index, qty) {
    qty = parseInt(qty);
    if (qty <= 0) {
      cart.splice(index, 1);
    } else if (qty > cart[index].maxStock) {
      alert('Melebihi stok tersedia (' + cart[index].maxStock + ')');
      cart[index].qty = cart[index].maxStock;
    } else {
      cart[index].qty = qty;
    }
    renderCart();
  }

  function removeItem(index) {
    cart.splice(index, 1);
    renderCart();
  }

  function renderCart() {
    const tbody = document.getElementById('cart-body');
    tbody.innerHTML = '';
    let total = 0;

    if (cart.length === 0) {
      tbody.innerHTML = '<tr><td colspan="4" class="text-center text-muted">Keranjang kosong</td></tr>';
    } else {
      cart.forEach((item, index) => {
        const subtotal = item.price * item.qty;
        total += subtotal;
        tbody.innerHTML += `
          <tr>
            <td>
              ${item.name}
              <input type="hidden" name="items[${index}][product_id]" value="${item.product_id}">
            </td>
            <td>
              <input type="number" name="items[${index}][qty]" value="${item.qty}" min="1" max="${item.maxStock}"
                class="form-control form-control-sm" onchange="updateQty(${index}, this.value)">
            </td>
            <td>${formatRupiah(subtotal)}</td>
            <td><button type="button" class="btn btn-sm btn-danger" onclick="removeItem(${index})">x</button></td>
          </tr>
        `;
      });
    }

    document.getElementById('total-display').innerText = formatRupiah(total);
    document.getElementById('total-display').dataset.total = total;
    calculateChange();
  }

  function calculateChange() {
    const total = Number(document.getElementById('total-display').dataset.total || 0);
    const paid = Number(document.getElementById('paid_amount').value || 0);
    const change = paid - total;
    document.getElementById('change-display').innerText = change >= 0 ? formatRupiah(change) : 'Kurang ' + formatRupiah(Math.abs(change));
  }

  document.getElementById('paid_amount').addEventListener('input', calculateChange);

  document.getElementById('search-product').addEventListener('input', function(e) {
    const keyword = e.target.value.toLowerCase();
    document.querySelectorAll('#product-list-table tbody tr').forEach(row => {
      const name = row.querySelector('.prod-name').innerText.toLowerCase();
      row.style.display = name.includes(keyword) ? '' : 'none';
    });
  });
</script>
@endpush