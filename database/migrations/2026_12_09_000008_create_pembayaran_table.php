<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->increments('id_pembayaran');
            $table->unsignedInteger('id_pesanan')->unique();
            $table->string('metode_pembayaran', 50);
            $table->decimal('jumlah_bayar', 15, 2);
            $table->enum('status_pembayaran', [
                'menunggu',
                'berhasil',
                'gagal',
                'kedaluwarsa',
            ])->default('menunggu');
            $table->string('id_transaksi_gateway', 100)->nullable();
            $table->dateTime('waktu_bayar')->nullable();
            $table->dateTime('dibuat_pada')->useCurrent();

            $table->foreign('id_pesanan')
                ->references('id_pesanan')
                ->on('pesanan')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
