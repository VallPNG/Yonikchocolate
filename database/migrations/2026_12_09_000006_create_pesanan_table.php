<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->increments('id_pesanan');
            $table->string('kode_pesanan', 30)->unique();
            $table->unsignedInteger('id_pengguna');
            $table->string('nama_penerima', 100);
            $table->string('no_telepon', 15);
            $table->text('alamat_pengiriman');
            $table->text('catatan')->nullable();
            $table->decimal('total_harga', 15, 2);
            $table->enum('status_pesanan', [
                'Menunggu Pembayaran',
                'Diproses',
                'Dikirim',
                'Selesai',
                'Dibatalkan',
            ])->default('Menunggu Pembayaran');
            $table->dateTime('batas_bayar')->nullable();
            $table->dateTime('tanggal_pesanan')->useCurrent();
            $table->dateTime('diubah_pada')->nullable();

            $table->foreign('id_pengguna')
                ->references('id_pengguna')
                ->on('pengguna')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
