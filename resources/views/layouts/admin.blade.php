<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AdminLTE Dashboard</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('adminlte/plugins/fontawesome-free/css/all.min.css') }}">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
            </li>
        </ul>
        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-link nav-link">Logout</button>
                </form>
            </li>
        </ul>
    </nav>
    <!-- /.navbar -->

    <!-- Sidebar -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="{{ route('admin.dashboard') }}" class="brand-link">
            <span class="brand-text font-weight-light">Admin Dashboard</span>
        </a>
        <div class="sidebar">
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column">
                   
                    <li class="nav-item">
                        
                            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item">
                    <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->is('admin/users') ? 'active' : '' }}">
                     <i class="nav-icon fas fa-users"></i>
                     <p>List User</p>
                     </a>
                    </li>
                    <li class="nav-item">
                    <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->is('admin/categories') ? 'active' : '' }}">
                     <i class="nav-icon fas fa-users"></i>
                     <p>Kategori Produk</p>
                     </a>
                    </li>
                    <li class="nav-item">
                    <a href="{{ route('admin.products.index') }}" class="nav-link {{ request()->is('admin/products') ? 'active' : '' }}">
                     <i data-lucide="package"></i>
                     <p>List Produk</p>
                     </a>
                    </li>
                    <li class="nav-item">
                    <a href="{{ route('admin.customers.index') }}" class="nav-link {{ request()->is('admin/customers') ? 'active' : '' }}">
                     <i data-lucide="receipt"></i>
                     <p>Data Pelanggan</p>
                     </a>
                    </li>
                    <li class="nav-item">
                    <a href="{{ route('admin.transactions.index') }}" class="nav-link {{ request()->is('admin/transactions') ? 'active' : '' }}">
                     <i data-lucide="receipt"></i>
                     <p>List Transaksi</p>
                     </a>
                    </li>
                    <li class="nav-item">
                    <a href="{{ route('admin.laporan.penjualan') }}" class="nav-link {{ request()->is('admin/laporan') ? 'active' : '' }}">
                     <i data-lucide="receipt"></i>
                     <p>Laporan</p>
                     </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>
    <!-- /.sidebar -->

    <!-- Content Wrapper -->
    <div class="content-wrapper">
        @yield('content')
    </div>

    <!-- Footer -->
    <footer class="main-footer text-center">
        <strong>Copyright © {{ date('Y') }} axell Project.</strong> All rights reserved.
    </footer>

</div>

<!-- Scripts -->
 <!-- icons -->
 <script src="https://unpkg.com/lucide@latest"></script>
<script>
  lucide.createIcons();
</script>
 <!-- end icons -->
<script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('adminlte/dist/js/adminlte.min.js') }}"></script>
<!-- animasi smooth pada CRUD -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if (session('success'))
<!-- animasi smooth pada CRUD -->
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '{{ session('success') }}',
        showConfirmButton: false,
        timer: 1500,
        timerProgressBar: true,
    })
</script>
@endif


@stack('scripts')
</body>
</html>
