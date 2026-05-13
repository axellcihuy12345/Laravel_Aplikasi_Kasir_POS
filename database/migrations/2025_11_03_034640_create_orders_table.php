<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
         Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->foreignId('customer_id')->nullable()->constrained('customers')->onDelete('cascade');
        $table->string('kode_pesanan')->unique();
        $table->string('nama_pelanggan')->nullable();
        $table->decimal('total_harga', 10, 2);
        $table->string('status')->default('pending');
        $table->decimal('diskon', 10, 2)->default(0);
        $table->decimal('uang_bayar', 10, 2)->nullable();
        $table->decimal('kembalian', 10, 2)->nullable();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
