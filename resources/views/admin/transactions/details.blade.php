@extends('layouts.admin')

@section('content')
<div class="container">
    <h2 class="mb-4">Detail Transaksi</h2>

    <div class="card mb-4">
        <div class="card-body">
            <p><strong>ID Transaksi:</strong> {{ $transaction->id }}</p>
            <p><strong>Nama Pelanggan:</strong> {{ $transaction->customer->name ?? '-' }}</p>
            <p><strong>Nama Kasir:</strong> {{ $transaction->user->name ?? 'Tidak diketahui' }}</p>
            <p><strong>Tanggal:</strong> {{ $transaction->created_at->format('d/m/Y H:i') }}</p>
            <p><strong>Total Harga:</strong> Rp {{ number_format($transaction->total_harga, 0, ',', '.') }}</p>
        </div>
    </div>

    <h4>Produk yang Dibeli</h4>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaction->details as $index => $detail)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $detail->product->name ?? '-' }}</td>
                    <td>{{ $detail->jumlah_produk }}</td>
                    <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">Tidak ada data detail penjualan</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <a href="{{ route('admin.transactions.index') }}" class="btn btn-secondary mt-3">Kembali</a>
</div>
@endsection
