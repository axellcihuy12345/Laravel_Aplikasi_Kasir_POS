<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Customer;
use App\Models\Order;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
{
    $status = $request->input('status');

    $transactions = Transaction::with('customer', 'user')
        ->when($status, function($query) use ($status) {
            $query->where('status', $status);
        })
        ->latest()
        ->paginate(10);

    return view('admin.transactions.index', compact('transactions'));
}


    public function create()
    {
        $customers = Customer::all();
        return view('admin.transactions.create', compact('customers'));
    }

    public function store(Request $request)
    {
    $request->validate([
        'customer_id' => 'required|exists:customers,id',
        'transaction_date' => 'required|date',
        'total_harga' => 'required|numeric|min:0',
    ]);

    Transaction::create([
        'customer_id' => $request->customer_id,
        'transaction_date' => $request->transaction_date,
        'total_harga' => $request->total_harga,
        'user_id' => auth()->id(), // otomatis isi user login (kasir/admin)
    ]);

    return redirect()->route('admin.transactions.index')->with('success', 'Transaksi berhasil ditambahkan.');
}

    public function show($id)
{
    $transaction = Transaction::with(['customer', 'details.product'])->findOrFail($id);
    return view('admin.detail_penjualans.show', compact('transaction'));
}



    public function edit(Transaction $transaction)
    {
        $customers = Customer::all();
        return view('admin.transactions.edit', compact('transaction', 'customers'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'transaction_date' => 'required|date',
            'total_harga' => 'required|numeric|min:0',
        ]);

        $transaction->update($request->all());
        return redirect()->route('admin.transactions.index')->with('success', 'Transaksi berhasil diperbarui!');
    }

    public function destroy(Transaction $transaction)
    {
        $transaction->delete();
        return redirect()->route('admin.transactions.index')->with('success', 'Transaksi berhasil dihapus!');
    }

    
}
