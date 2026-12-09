<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promosi_produk', function (Blueprint $table) {
            $table->increments('id_promosi_produk');
            $table->unsignedInteger('id_promosi');
            $table->unsignedInteger('id_produk');

            $table->foreign('id_promosi')
                ->references('id_promosi')
                ->on('promosi')
                ->cascadeOnDelete();

            $table->foreign('id_produk')
                ->references('id_produk')
                ->on('produk')
                ->cascadeOnDelete();

            $table->unique(['id_promosi', 'id_produk']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promosi_produk');
    }
};
