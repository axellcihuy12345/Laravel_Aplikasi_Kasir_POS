@extends('layouts.kasir')
@section('title', 'Pilih Menu')

@section('content')
<div class="card p-3">
    <h5 class="mb-3">Pilih Pesanan</h5>

    <div class="row g-3">
        @foreach ($products as $p)
        <div class="col-md-3">
            <div class="product-card {{ $p->stock == 0 ? 'opacity-50' : '' }}"
                 data-id="{{ $p->id }}"
                 data-stock="{{ $p->stock }}">

                <img src="{{ asset('storage/'.$p->image) }}" class="img-fluid rounded mb-2">

                <h6>{{ $p->name }}</h6>
                <p class="text-success mb-1">
                    Rp {{ number_format($p->price, 0, ',', '.') }}
                </p>

                <p class="text-muted small">
                    Stok: <span class="stock-text">{{ $p->stock }}</span>
                </p>

                @if($p->stock > 0)
                    <button class="btn btn-sm btn-warning"
                        onclick="addToCart({{ $p->id }}, '{{ $p->name }}', {{ $p->price }}, '{{ asset('storage/'.$p->image) }}')">
                        <i class="fas fa-cart-plus"></i>
                    </button>
                @else
                    <button class="btn btn-sm btn-secondary" disabled>Stok Habis</button>
                @endif
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
