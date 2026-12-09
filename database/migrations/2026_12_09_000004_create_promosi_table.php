<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promosi', function (Blueprint $table) {
            $table->increments('id_promosi');
            $table->unsignedInteger('id_produk')->nullable();
            $table->string('judul_promosi', 150);
            $table->text('deskripsi')->nullable();
            $table->enum('jenis_diskon', ['persentase', 'nominal']);
            $table->decimal('nilai_diskon', 12, 2);
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->dateTime('dibuat_pada')->useCurrent();

            $table->foreign('id_produk')
                ->references('id_produk')
                ->on('produk')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promosi');
    }
};
