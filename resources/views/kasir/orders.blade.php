@extends('layouts.kasir')

@section('title', 'List Pesanan')

@section('content')
<div class="card shadow-sm border-0" style="border-radius: 10px;">
    <div class="card-body">
        <h5 class="fw-bold mb-3">List Pesanan</h5>

        {{-- Search Bar --}}
        <div class="mb-3">  
            <input type="text" id="searchInput" class="form-control" placeholder="🔍 Cari id/nama pelanggan" onkeyup="searchTable()">
        </div>

        {{-- Table --}}
        <div class="table-responsive">
            <table class="table align-middle text-center" id="ordersTable">
                <thead class="table-light">
                    <tr>
                        <th style="width: 80px;">ID</th>
                        <th>Nama Pelanggan</th>
                        <th>Total Harga</th>
                        <th>Tanggal Pesanan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>{{ str_pad($order->id, 3, '0', STR_PAD_LEFT) }}</td>
                            <td>{{ $order->nama_pelanggan }}</td>
                            <td>Rp.{{ number_format($order->total_harga, 0, ',', '.') }}</td>
                            <td>{{ $order->created_at->format('d/m/Y') }}</td>
                            <td>
                                @if($order->status == 'Selesai')
                                    <span class="text-success fw-semibold">Selesai</span>
                                @elseif($order->status == 'Menunggu Pembayaran')
                                    <span class="text-warning fw-semibold">Menunggu Pembayaran</span>
                                @elseif($order->status == 'Dibatalkan')
                                    <span class="text-danger fw-semibold">Dibatalkan</span>
                                @else
                                    <span class="text-secondary">{{ $order->status }}</span>
                                @endif
                            </td>
                            <td>
                                {{-- Tombol Bayar --}}
                                <button class="btn btn-success btn-sm" onclick="showOrderDetail({{ $order->id }})">
                                    <i class="fa-solid fa-cash-register"></i> Bayar
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-muted text-center py-3">Belum ada pesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Detail Pesanan -->
<div class="modal fade" id="orderDetailModal" tabindex="-1" aria-labelledby="orderDetailLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="orderDetailLabel">Detail Pesanan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="orderDetailContent">
          <p class="text-center text-muted">Memuat data...</p>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- Script --}}
@push('scripts')
<script>
    function searchTable() {
        const input = document.getElementById("searchInput").value.toLowerCase();
        const rows = document.querySelectorAll("#ordersTable tbody tr");
        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            row.style.display = text.includes(input) ? "" : "none";
        });
    }

    // Fungsi tampilkan detail pesanan ke dalam modal
    function showOrderDetail(orderId) {
        const modal = new bootstrap.Modal(document.getElementById('orderDetailModal'));
        const contentDiv = document.getElementById('orderDetailContent');
        contentDiv.innerHTML = '<p class="text-center text-muted">Memuat data...</p>';
        modal.show();

        // Ambil data detail dari controller
        fetch(`/kasir/orders/${orderId}`)
            .then(response => response.text())
            .then(html => {
                contentDiv.innerHTML = html;

                // ✅ Tambahkan event listener setelah konten dimuat
                const btnHitung = contentDiv.querySelector('#btnHitungKembalian');
                if (btnHitung) {
                    btnHitung.addEventListener('click', function() {
                        const totalDiv = contentDiv.querySelector('#total_harga');
                        const diskonInput = contentDiv.querySelector('#diskon');
                        const bayarInput = contentDiv.querySelector('#uang_bayar');
                        const totalSetelahDiskon = contentDiv.querySelector('#total_setelah_diskon');
                        const kembalianInput = contentDiv.querySelector('#kembalian');

                        const total = parseFloat(totalDiv?.dataset.total || 0);
                        const diskonPersen = parseFloat(diskonInput?.value || 0);
                        const bayar = parseFloat(bayarInput?.value || 0);

                        const totalDiskon = total - (total * diskonPersen / 100);
                        const kembalian = bayar - totalDiskon;

                        totalSetelahDiskon.value = `Rp ${totalDiskon.toLocaleString('id-ID')}`;
                        kembalianInput.value = kembalian >= 0
                            ? `Rp ${kembalian.toLocaleString('id-ID')}`
                            : 'Uang tidak cukup';
                    });
                }
            })
            .catch(() => {
                contentDiv.innerHTML = '<p class="text-danger text-center">Gagal memuat data pesanan.</p>';
            });
    }
</script>
@endpush
@endsection
