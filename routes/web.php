<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DetailPenjualanController;
use App\Http\Controllers\LaporanController;

Route::get('/', function () {
    if (Auth::check()) { // Mengecek apakah user sudah login
        $user = Auth::user(); // Mengambil data user yang login
        if ($user->role === 'admin') { 
            return redirect()->route('admin.dashboard'); // Arahkan ke dashboard admin
        } elseif ($user->role === 'kasir') {
            return redirect()->route('kasir.dashboard'); // Arahkan ke dashboard kasir
        }
    }
    return redirect()->route('login'); // Jika belum login, arahkan ke login
});

// Semua route di bawah ini hanya bisa diakses oleh user yang sudah login.
// Middleware 'auth' mencegah akses tanpa login.
Route::middleware(['auth'])->group(function () {

    // Kasir dashboard
    // Prefix: '/kasir' semua URL diawali dengan /kasir/
    // Name prefix: 'kasir.'  penamaan route jadi misal kasir.dashboard, kasir.orders.show
    Route::prefix('kasir')->name('kasir.')->group(function () {
        Route::get('/dashboard', [KasirController::class, 'dashboard'])->name('dashboard');
        Route::get('/', [KasirController::class, 'index'])->name('index');
        Route::get('/orders', [KasirController::class, 'orders'])->name('orders');
        Route::post('/orders/store', [KasirController::class, 'store'])->name('store');
        Route::get('/orders/{id}', [KasirController::class, 'showOrder'])->name('orders.show');
        Route::post('/orders/bayar/{id}', [KasirController::class, 'bayar'])->name('bayar');
        Route::get('/receipt/{id}', [KasirController::class, 'receipt'])->name('receipt');
    });

      // Admin dashboard
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/transactions/{id}/details', [DetailPenjualanController::class, 'show'])
            ->name('transactions.details');
        Route::resources([
               'users' => UserController::class,
               'categories' => CategoryController::class,
               'products' => ProductController::class,
               'customers' => CustomerController::class,
               'transactions' => TransactionController::class,
           ]);

    Route::get('/laporan-penjualan', [LaporanController::class, 'index'])
        ->name('laporan.penjualan');

        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
        Route::post('/orders/{id}/update-status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
    });
});

    Route::middleware('auth')->group(function () {
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });

require __DIR__.'/auth.php';