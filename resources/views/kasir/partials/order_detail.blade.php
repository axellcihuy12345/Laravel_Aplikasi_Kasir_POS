

    <div class="card-body">

        <!-- Info Pesanan -->
        <div class="mb-3">
            <p class="mb-1"><strong>Pelanggan:</strong> {{ $order->nama_pelanggan ?? '-' }}</p>
            <p class="mb-0"><strong>Tanggal:</strong> {{ $order->created_at->format('d/m/Y') }}</p>
        </div>

        <hr>

        <!-- Daftar Item -->
        <h6 class="fw-bold mb-2">Item Pesanan</h6>
        <ul class="list-group mb-3">
            @foreach ($order->items as $item)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <strong>{{ $item->product->name }}</strong><br>
                        <small class="text-muted">Qty: {{ $item->quantity }}</small>
                    </div>
                    <span>
                        Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                    </span>
                </li>
            @endforeach
        </ul>

        <!-- Total -->
        <div class="alert alert-danger d-flex justify-content-between align-items-center">
            <strong>Total Harga</strong>
            <strong id="total_harga" data-total="{{ floatval($order->total_harga) }}">
                Rp {{ number_format($order->total_harga, 0, ',', '.') }}
            </strong>
        </div>

        <!-- Form Pembayaran -->
        <form action="{{ route('kasir.bayar', $order->id) }}" method="POST" id="formBayar">
            @csrf

            <div class="form-group">
                <label>Diskon (%)</label>
                <input type="number" class="form-control" id="diskon" name="diskon"
                       value="0" min="0" max="100">
            </div>

            <div class="form-group">
                <label>Uang Bayar</label>
                <input type="number" class="form-control" id="uang_bayar" name="uang_bayar" required>
            </div>

            <div class="form-group">
                <label>Total Setelah Diskon</label>
                <input type="text" class="form-control bg-light" id="total_setelah_diskon" readonly>
            </div>

            <div class="form-group">
                <label>Kembalian</label>
                <input type="text" class="form-control bg-light text-success fw-bold" id="kembalian" readonly>
            </div>

            <button type="button" class="btn btn-info btn-block mb-2" id="btnHitungKembalian">
                <i class="fas fa-calculator mr-1"></i> Hitung Kembalian
            </button>

            <button type="submit" class="btn btn-success btn-block">
                <i class="fas fa-print mr-1"></i> Bayar & Lihat Struk
            </button>
        </form>

    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const total = parseFloat(document.getElementById('total_harga').dataset.total) || 0;
    const diskon = document.getElementById('diskon');
    const bayar = document.getElementById('uang_bayar');
    const totalSetelahDiskon = document.getElementById('total_setelah_diskon');
    const kembalian = document.getElementById('kembalian');
    const btnHitung = document.getElementById('btnHitungKembalian');

    function hitung() {
        const diskonPersen = parseFloat(diskon.value) || 0;
        const potongan = total * diskonPersen / 100;
        const totalAkhir = total - potongan;
        const uangBayar = parseFloat(bayar.value) || 0;
        const kembali = uangBayar - totalAkhir;

        totalSetelahDiskon.value = 'Rp ' + totalAkhir.toLocaleString('id-ID');
        kembalian.value = kembali >= 0 ? 'Rp ' + kembali.toLocaleString('id-ID') : 'Rp 0';
    }

    btnHitung.addEventListener('click', hitung);
    diskon.addEventListener('input', hitung);
    bayar.addEventListener('input', hitung);

    hitung();
});
</script>
@endpush
