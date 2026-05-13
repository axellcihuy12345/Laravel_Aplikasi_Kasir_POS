@extends('layouts.kasir')

@section('content')
<div class="card">
    <div class="card-body">
        <h4>Selamat datang, {{ Auth::user()->name }} 👋</h4>
        <p>Gunakan panel di sebelah kiri untuk memulai transaksi atau melihat daftar pesanan.</p>
        <a href="{{ route('kasir.index') }}" class="btn btn-primary">Mulai Transaksi</a>
    </div>
</div>
@endsection
