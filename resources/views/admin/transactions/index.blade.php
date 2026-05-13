@extends('layouts.admin')

@section('content')
<div class="container">
    <h2 class="mb-4">Daftar Transaksi</h2>

    <form action="{{ route('admin.transactions.index') }}" method="GET" class="mb-3 d-flex align-items-center gap-2">
        <a href="{{ route('admin.transactions.create') }}" class="btn btn-primary">+ Tambah Transaksi</a>
        <select name="status" class="form-select w-auto">
            <option value="">Semua</option>
            <option value="pending" {{ request('status')=='pending' ? 'selected' : '' }}>Pending</option>
            <option value="paid" {{ request('status')=='paid' ? 'selected' : '' }}>Paid</option>
        </select>
        <button class="btn btn-primary">Filter</button>
    </form>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Pelanggan</th>
                <th>Kasir</th>
                <th>Tanggal</th>
                <th>Total Harga</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $transaction)
                <tr>
                    <td>{{ $transaction->id }}</td>
                    <td>{{ $transaction->customer->name ?? '-' }}</td>
                    <td>{{ $transaction->user->name ?? 'Tidak diketahui' }}</td>
                    <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        @if($transaction->status === 'paid')
                            Rp {{ number_format($transaction->total_harga - $transaction->diskon, 0, ',', '.') }}
                        @else
                            Rp {{ number_format($transaction->total_harga, 0, ',', '.') }}
                        @endif
                    </td>
                    <td>
                        @if($transaction->status === 'paid')
                            <span class="badge bg-success">Paid</span>
                        @else
                            <span class="badge bg-warning text-dark">Pending</span>
                        @endif
                    </td>
                    <td>
                        <!-- 🔹 Tombol Lihat Detail -->
                        <a href="{{ route('admin.transactions.details', $transaction->id) }}" 
                           class="btn btn-info btn-sm">
                            <i class="bi bi-eye"></i> Lihat Detail
                        </a>

                        <!-- 🔹 Tombol Edit -->
                        <a href="{{ route('admin.transactions.edit', $transaction->id) }}" 
                           class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil"></i> Edit
                        </a>

                        <!-- 🔹 Tombol Hapus -->
                        <form action="{{ route('admin.transactions.destroy', $transaction->id) }}" 
                              method="POST" 
                              class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" 
                                    onclick="return confirm('Yakin ingin menghapus transaksi ini?')">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada transaksi</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="d-flex justify-content-end mt-3">
        {{ $transactions->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
