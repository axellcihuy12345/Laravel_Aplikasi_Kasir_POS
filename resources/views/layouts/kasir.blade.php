<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir - @yield('title')</title>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    {{-- AdminLTE CSS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    {{-- Bootstrap --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <style>
        /* Hilangkan scroll horizontal */
        html, body {
            overflow-x: hidden;
        }

        {
            max-width: 100%;
            margin: 0;
            padding-right: 0;
            padding-left: 0;
        }
        .product-card {
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 10px;
            text-align: center;
            transition: 0.3s;
            cursor: pointer;
            background: #fff;
        }
        .product-card:hover {
            transform: scale(1.03);
        }
        .cart-box {
            background: #fff;
            border-radius: 10px;
            padding: 15px;
            height: 100vh;
            border-left: 1px solid #ddd;
            overflow-y: auto;
        }
        .cart-item {
            border-bottom: 1px solid #ddd;
            padding: 10px 0;
        }
        .cart-total {
            font-weight: bold;
            font-size: 1.1rem;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .main-sidebar {
            background-color: #343a40 !important;
        }
        .nav-sidebar .nav-link.active {
            background-color: #007bff !important;
            color: #fff !important;
        }
        .mb-2 {
        margin-bottom: 6px !important;
        }
        .form-control {
        height: 38px;
        font-size: 14px;
        padding: 6px 10px;
        }
        .row > [class*="col-"] {
        padding-left: 6px;
        padding-right: 6px;
        }
    </style>

    @stack('styles')
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    {{-- Navbar --}}
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">Logout</button>
                </form>
            </li>
        </ul>
    </nav>

    {{-- Sidebar --}}
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="#" class="brand-link text-center">
            <span class="brand-text font-weight-light">LOGO KASIR</span>
        </a>

        <div class="sidebar">
            <nav class="mt-3">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview">
                    <li class="nav-item">
                        <a href="{{ route('kasir.index') }}" class="nav-link {{ request()->routeIs('kasir.index') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-utensils"></i>
                            <p>Pilih Menu</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('kasir.orders') }}" class="nav-link {{ request()->routeIs('kasir.orders') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-list"></i>
                            <p>List Pesanan</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    {{-- Konten utama --}}
    <div class="content-wrapper">
        <section class="content pt-3">
            <div class="container-fluid">
                <div class="row">
                    {{-- Area Produk --}}
                    <div class="{{ Request::is('kasir/orders') ? 'col-md-12' : 'col-md-8' }}">
                        @yield('content')
                    </div>

                    {{-- Area Keranjang hanya muncul kalau bukan di halaman orders --}}
                    @if (!Request::is('kasir/orders'))
                        <div class="col-md-4">
                            <div class="cart-box shadow-sm">
                                <h5 class="mb-3 text-center"><i class="fas fa-shopping-cart"></i> Keranjang Pesanan</h5>
                                <div id="cart-items"></div>

                                <form class="mt-3" id="checkout-form">
                                    <input type="text" class="form-control mb-2" placeholder="Masukan Nama Pelanggan" id="customer_name">
                                    <input type="text" class="form-control mb-2" placeholder="Masukan No Telepon Pelanggan">
                                    <input type="text" class="form-control mb-2" placeholder="Masukan Alamat Pelanggan">

                                    <div class="cart-total mb-2">
                                        Total : Rp <span id="cart-total">0</span>
                                    </div>

                                    {{-- Tombol pesan sudah berfungsi --}}
                                    <button type="button" class="btn btn-success w-100 mb-2" id="btnCheckout">
                                    Pesan
                                    </button>

                                    <button type="button" class="btn btn-danger w-100" onclick="clearCart()">Hapus semua</button>
                                </form>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </section>

        {{-- Footer --}}
        <footer class="main-footer text-center p-2" style="background-color: #f8f9fa; width: 100%; margin: 0;">
            <strong>Copyright © 2025 <span>axell Project</span>.</strong> All rights reserved.
        </footer>
    </div>
</div>

{{-- Script --}}
{{-- Script --}}
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
let cart = [];

function addToCart(id, name, price, image) {
    const existing = cart.find(item => item.id === id);
    if (existing) {
        existing.qty++;
    } else {
        cart.push({ id, name, price, qty: 1, image });
    }
    renderCart();
}

function renderCart() {
    const cartDiv = document.getElementById('cart-items');
    cartDiv.innerHTML = '';
    let total = 0;

    cart.forEach(item => {
        total += item.price * item.qty;
        cartDiv.innerHTML += `
        <div class="cart-item d-flex justify-content-between align-items-center mb-2">
            <div class="d-flex align-items-center gap-2">
                <img src="${item.image}" width="45" height="45" class="rounded">
                <div>
                    <strong>${item.name}</strong><br>
                    Rp ${item.price.toLocaleString()}
                </div>
            </div>
            <div>
                <button class="btn btn-sm btn-danger" onclick="changeQty(${item.id}, -1)">-</button>
                <span class="mx-2">${item.qty}</span>
                <button class="btn btn-sm btn-success" onclick="changeQty(${item.id}, 1)">+</button>
            </div>
        </div>`;
    });

    document.getElementById('cart-total').innerText = total.toLocaleString();
}

function changeQty(id, delta) {
    const item = cart.find(i => i.id === id);
    if (!item) return;

    item.qty += delta;
    if (item.qty <= 0) {
        cart = cart.filter(i => i.id !== id);
    }

    renderCart();
}

function clearCart() {
    cart = [];
    renderCart();
}

/* =============================
   KONFIRMASI PESANAN (POPUP)
============================= */
document.querySelector('#checkout-form button.btn-success')
.addEventListener('click', function () {

    if (cart.length === 0) {
        Swal.fire('Keranjang kosong', 'Tambahkan produk terlebih dahulu', 'warning');
        return;
    }

    const name = document.getElementById('customer_name').value;
    const phone = document.querySelector('input[placeholder="Masukan No Telepon Pelanggan"]').value;
    const address = document.querySelector('input[placeholder="Masukan Alamat Pelanggan"]').value;

    if (!name) {
        Swal.fire('Nama belum diisi', 'Masukkan nama pelanggan', 'warning');
        return;
    }

    const total = cart.reduce((sum, i) => sum + (i.price * i.qty), 0);

    // 🔥 POPUP KONFIRMASI
    Swal.fire({
        title: 'Konfirmasi Pesanan',
        html: `
            <p><strong>Pelanggan:</strong> ${name}</p>
            <p><strong>Total:</strong> Rp ${total.toLocaleString()}</p>
            <p>Lanjutkan simpan pesanan?</p>
        `,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Simpan',
        cancelButtonText: 'Batal'
    }).then(async (result) => {
        if (!result.isConfirmed) return;

        // 🔹 loading
        Swal.fire({
            title: 'Menyimpan pesanan...',
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading()
        });

        try {
            const response = await fetch("{{ route('kasir.store') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    nama_pelanggan: name,
                    phone,
                    address,
                    total_harga: total,
                    items: cart
                })
            });

            const data = await response.json();
            Swal.close();

            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: data.message,
                    timer: 1500,
                    showConfirmButton: false
                });

                clearCart();
            document.getElementById('customer_name').value = '';
            document.querySelector('input[placeholder="Masukan No Telepon Pelanggan"]').value = '';
            document.querySelector('input[placeholder="Masukan Alamat Pelanggan"]').value = '';
            } else {
                Swal.fire('Gagal', data.message, 'error');
            }

        } catch (error) {
            Swal.close();
            Swal.fire('Error', 'Gagal menyimpan pesanan', 'error');
        }
    });
});
</script>



@stack('scripts')
</body>
</html>
