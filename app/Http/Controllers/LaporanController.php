<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::where('status', 'paid');

        if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {
            $query->whereBetween('created_at', [
                $request->tanggal_awal . ' 00:00:00',
                $request->tanggal_akhir . ' 23:59:59'
            ]);
        }

        $transactions = $query->orderBy('created_at', 'desc')->get();

        $totalPenjualan  = $transactions->sum('total_harga');
        $jumlahTransaksi = $transactions->count();

        return view('admin.laporan.penjualan', compact(
            'transactions',
            'totalPenjualan',
            'jumlahTransaksi'
        ));
    }
}
