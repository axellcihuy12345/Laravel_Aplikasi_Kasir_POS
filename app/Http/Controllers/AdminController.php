<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Order; // gunakan Order, bukan Transaction
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Total pengguna (admin + kasir)
        $totalUsers = User::count();

        // Total transaksi (semua order)
        $totalTransactions = Order::count();

        // Total pendapatan (hanya paid)
        $totalPendapatan = Order::where('status', 'paid')->sum('total_harga');

        // Persentase transaksi paid
        $totalPaid = Order::where('status', 'paid')->count();
        $statistik = $totalTransactions ? round(($totalPaid / $totalTransactions) * 100) : 0;

        // Chart mingguan
        $weekStart = Carbon::now()->startOfWeek();
        $weekEnd = Carbon::now()->endOfWeek();

        $weeklySales = Order::where('status','paid')
            ->whereBetween('created_at', [$weekStart, $weekEnd])
            ->get()
            ->groupBy(function($date) {
                return Carbon::parse($date->created_at)->format('D'); // Mon, Tue ...
            });

        $days = ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'];
        $salesData = [];
        foreach($days as $day) {
            $salesData[] = isset($weeklySales[$day]) ? $weeklySales[$day]->sum('total_harga') : 0;
        }

        return view('admin.dashboard', compact(
            'totalUsers', 
            'totalTransactions', 
            'totalPendapatan', 
            'statistik', 
            'salesData'
        ));
    }

    
}
