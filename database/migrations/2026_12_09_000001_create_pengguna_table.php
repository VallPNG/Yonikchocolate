<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi untuk membuat tabel pengguna.
     */
    public function up(): void
    {
        Schema::create('pengguna', function (Blueprint $table) {
            $table->increments('id_pengguna');
            $table->string('username', 30)->unique();
            $table->string('password_hash', 255);
            $table->string('nama_lengkap', 100);
            $table->string('no_telepon', 15);
            $table->enum('peran', ['pelanggan', 'admin'])->default('pelanggan');
            $table->unsignedTinyInteger('percobaan_gagal')->default(0);
            $table->dateTime('terkunci_sampai')->nullable();
            $table->dateTime('dibuat_pada')->useCurrent();
        });
    }

    /**
     * Kembalikan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengguna');
    }
};
