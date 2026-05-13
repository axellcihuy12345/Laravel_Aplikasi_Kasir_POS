@extends('layouts.admin')

@section('content')
<div class="container">
    <h3 class="mb-4">Laporan Penjualan</h3>

    {{-- Filter Tanggal --}}
    <form method="GET" class="row g-3 mb-4">
        <div class="col-md-4">
            <label>Tanggal Awal</label>
            <input type="date" name="tanggal_awal" class="form-control"
                value="{{ request('tanggal_awal') }}">
        </div>

        <div class="col-md-4">
            <label>Tanggal Akhir</label>
            <input type="date" name="tanggal_akhir" class="form-control"
                value="{{ request('tanggal_akhir') }}">
        </div>

        <div class="col-md-4 d-flex align-items-end">
            <button class="btn btn-primary">Filter</button>
        </div>
    </form>

    {{-- Ringkasan --}}
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card p-3">
                <h6>Total Penjualan</h6>
                <h4>Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</h4>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card p-3">
                <h6>Jumlah Transaksi</h6>
                <h4>{{ $jumlahTransaksi }}</h4>
            </div>
        </div>
    </div>

    {{-- Tabel --}}
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Transaksi</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transactions as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->kode_pesanan }}</td>
                            <td>{{ $item->created_at->format('d-m-Y') }}</td>
                            <td>Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge bg-success">PAID</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                Data tidak ditemukan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
