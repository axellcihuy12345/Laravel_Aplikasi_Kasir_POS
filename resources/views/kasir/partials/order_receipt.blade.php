<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Pesanan #{{ $order->id }}</title>
    <style>
        @page {
            size: 80mm auto;
            margin: 5mm;
        }
        body {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            width: 80mm;
            margin: 0 auto;
        }
        .header {
            text-align: center;
            border-bottom: 1px dashed #000;
            margin-bottom: 8px;
            padding-bottom: 4px;
        }
        .header h2 {
            font-size: 14px;
            margin: 0;
        }
        .info p { margin: 2px 0; }
        .items {
            border-top: 1px dashed #000;
            border-bottom: 1px dashed #000;
            padding: 5px 0;
            margin-bottom: 6px;
        }
        .item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3px;
        }
        .item-name { width: 65%; }
        .item-price { text-align: right; width: 35%; }
        .summary {
            margin-top: 6px;
            border-top: 1px dashed #000;
            border-bottom: 1px dashed #000;
            padding: 5px 0;
        }
        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2px;
        }
        .footer {
            text-align: center;
            border-top: 1px dashed #000;
            margin-top: 8px;
            padding-top: 4px;
            font-size: 11px;
        }
        .btn-print {
            display: block;
            text-align: center;
            background: #28a745;
            color: white;
            text-decoration: none;
            padding: 6px 0;
            border-radius: 4px;
            margin: 10px auto;
            width: 90%;
        }
        .btn-print:hover { background: #218838; }
    </style>
</head>
<body>
    <div class="header">
        <h2>WARUNG AXELL</h2>
        <p>Jl. Mawar Merah</p>
        <p>Telp: 0812-3456-7890</p>
    </div>

    <div class="info">
        <p><strong>Pelanggan:</strong> {{ $order->nama_pelanggan ?? '-' }}</p>
        <p><strong>Tanggal:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
        <p><strong>Kode Pesanan:</strong> {{ $order->kode_pesanan }}</p>
    </div>

    <div class="items">
        @foreach ($order->items as $item)
            <div class="item">
                <div class="item-name">
                    {{ $item->product->name }} ({{ $item->quantity }})
                </div>
                <div class="item-price">
                    Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                </div>
            </div>
        @endforeach
    </div>

    @php
        $diskonPersen = $order->total_harga > 0 ? ($order->diskon / $order->total_harga * 100) : 0;
        $totalSetelahDiskon = $order->total_harga - $order->diskon;
    @endphp

    <div class="summary">
        <div class="summary-item">
            <span>Subtotal</span>
            <span>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
        </div>
        <div class="summary-item">
            <span>Diskon ({{ number_format($diskonPersen, 0) }}%)</span>
            <span>- Rp {{ number_format($order->diskon, 0, ',', '.') }}</span>
        </div>
        <div class="summary-item">
            <strong>Total Setelah Diskon</strong>
            <strong>Rp {{ number_format($totalSetelahDiskon, 0, ',', '.') }}</strong>
        </div>
        <hr>
        <div class="summary-item">
            <span>Uang Bayar</span>
            <span>Rp {{ number_format($order->uang_bayar, 0, ',', '.') }}</span>
        </div>
        <div class="summary-item">
            <span>Kembalian</span>
            <span>Rp {{ number_format($order->kembalian, 0, ',', '.') }}</span>
        </div>
    </div>

    <div class="footer">
        <p>Terima kasih telah berbelanja!</p>
    </div>

    <a href="{{ route('kasir.dashboard') }}" class="btn-print">← Kembali ke Kasir</a>

    <!-- 🔹 Tambahan: Otomatis cetak struk -->
    <script>
        window.addEventListener('load', function () {
            setTimeout(() => {
                window.print();
            }, 600); // delay 0.6 detik biar halaman sempat ter-render
        });
    </script>
</body>
</html>
