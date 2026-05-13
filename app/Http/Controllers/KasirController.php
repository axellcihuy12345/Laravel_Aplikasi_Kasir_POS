<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Transaction;
use App\Models\DetailPenjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KasirController extends Controller
{
    
    // Dashboard kasir
    public function dashboard()
    {
        return view('kasir.dashboard');
    }

    // Halaman utama kasir (menampilkan produk & pelanggan)
    public function index()
    {
        $products = Product::all();
        $customers = Customer::all();

        return view('kasir.index', compact('products', 'customers'));
    }


    // Tampilkan semua pesanan
    public function orders()
    {
        $orders = Order::with('customer')->latest()->get();
        return view('kasir.orders', compact('orders'));
    }

    // Detail pesanan tertentu
    public function showOrder($id)
    {
        $order = Order::with(['items.product', 'customer'])->findOrFail($id);
        return view('kasir.partials.order_detail', compact('order'));
    }

    // Cetak struk pembelian
    public function receipt($id)
    {
        $order = Order::with('items.product')->findOrFail($id);
        return view('kasir.partials.order_receipt', compact('order'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string',
            'phone' => 'nullable|string',
            'items' => 'required|array|min:1',
        ]);

        DB::beginTransaction();

        try {
            // buat customer baru
            $customer = Customer::firstOrCreate(
                ['phone' => $request->phone],
                [
                    'name' => $request->nama_pelanggan,
                    'address' => $request->address,
                ]
            );

            // Hitung total harga pesanan
            $totalHarga = collect($request->items)->sum(function ($item) {
                return $item['qty'] * $item['price'];
            });

            // Buat order baru
            $order = Order::create([
                'kode_pesanan' => 'PSN-' . rand(1000, 9999),
                'customer_id' => $customer->id,
                'nama_pelanggan' => $request->nama_pelanggan,
                'total_harga' => $totalHarga,
                'diskon' => 0,
                'uang_bayar' => 0,
                'kembalian' => 0,
                'status' => 'pending',
            ]);

            // Simpan item pesanan
            foreach ($request->items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['id'],
                    'quantity' => $item['qty'],
                    'price' => $item['price'],
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Pesanan berhasil disimpan!',
                'order_id' => $order->id,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ]);
        }
    }


    public function bayar(Request $request, $id)
    {
        $order = Order::with('items.product')->findOrFail($id);

        $request->validate([
            'diskon' => 'nullable|numeric|min:0|max:100',
            'uang_bayar' => 'required|numeric|min:0',
        ]);

        $diskonPersen = $request->diskon ?? 0;
        $diskonNilai = $order->total_harga * $diskonPersen / 100;
        $totalSetelahDiskon = $order->total_harga - $diskonNilai;
        $uangBayar = $request->uang_bayar;

        if ($uangBayar < $totalSetelahDiskon) {
            return back()->with('error', 'Uang bayar tidak cukup untuk total setelah diskon!');
        }

        $kembalian = $uangBayar - $totalSetelahDiskon;

        DB::beginTransaction();

        try {
            // Update data order
            $order->update([
                'diskon' => $diskonNilai,
                'uang_bayar' => $uangBayar,
                'kembalian' => $kembalian,
                'status' => 'paid',
            ]);

            // Kurangi stok produk
            foreach ($order->items as $item) {
                if ($item->product) {
                    $product = $item->product;
                    $product->stock = max(0, $product->stock - $item->quantity);
                    $product->save();
                }
            }

            // Simpan data transaksi utama
            $transaction = Transaction::create([
                'user_id' => auth()->id(),
                'customer_id' => $order->customer_id,
                'total_harga' => $totalSetelahDiskon,
                'transaction_date' => now(),
                'status' => 'paid',
            ]);

            // Simpan detail penjualan
            foreach ($order->items as $item) {
                DetailPenjualan::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $item->product_id,
                    'jumlah_produk' => $item->quantity,
                    'subtotal' => $item->quantity * $item->price,
                ]);
            }

            DB::commit();

            return redirect()
                ->route('kasir.receipt', $order->id)
                ->with('success', 'Pembayaran berhasil! Transaksi dan detail penjualan tersimpan.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

}
