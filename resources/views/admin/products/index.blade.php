@extends('layouts.admin')

@section('content')
<div class="p-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold mb-0">List Produk</h3>

        <a href="{{ route('admin.products.create') }}" class="btn btn-success btn-sm">
            Tambah Produk
        </a>
    </div>

    <!-- FILTER -->
    <form method="GET" action="{{ route('admin.products.index') }}"
          class="d-flex gap-2 mb-4" style="max-width: 500px;">
        
        <div class="input-group input-group-sm">
            <span class="input-group-text bg-white">🔍</span>
            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Cari Nama Produk"
                   value="{{ request('search') }}">
        </div>

        <select name="category_id" class="form-select me-2">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
                <button class="btn btn-primary">Filter</button>
    </form>

    <!-- TABLE -->
    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="border-bottom">
                <tr class="text-muted">
                    <th style="width:80px">ID</th>
                    <th>Kategori</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th style="width:120px">Gambar</th>
                    <th style="width:80px">Stok</th>
                    <th style="width:60px" class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td>{{ str_pad($product->id, 3, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $product->category->name ?? '-' }}</td>
                        <td>{{ $product->name }}</td>
                        <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td>
                            @if ($product->image)
                                <img src="{{ asset('storage/'.$product->image) }}"
                                     width="55"
                                     class="rounded">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>{{ $product->stock }}</td>
                        <td class="text-center">
                            <a href="{{ route('admin.products.edit', $product->id) }}"
                               class="text-dark me-2"
                               title="Edit">✏️</a>

                            <form action="{{ route('admin.products.destroy', $product->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Hapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-link p-0 text-danger" title="Hapus">
                                    🗑️
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            Tidak ada produk
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
