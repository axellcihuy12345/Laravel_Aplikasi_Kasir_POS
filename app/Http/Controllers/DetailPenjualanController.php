<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class DetailPenjualanController extends Controller
{
    public function show($id)
{
    $transaction = Transaction::with(['customer', 'details.product'])
        ->findOrFail($id);

    return view('admin.transactions.details', compact('transaction'));
}
}

