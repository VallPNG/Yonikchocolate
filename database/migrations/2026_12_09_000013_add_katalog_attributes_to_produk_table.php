<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produk', function (Blueprint $table) {
            if (! Schema::hasColumn('produk', 'kadar_kakao')) {
                $table->string('kadar_kakao', 50)->nullable()->after('deskripsi');
            }
            if (! Schema::hasColumn('produk', 'asal_kakao')) {
                $table->string('asal_kakao', 100)->nullable()->after('kadar_kakao');
            }
            if (! Schema::hasColumn('produk', 'label_badge')) {
                $table->string('label_badge', 50)->nullable()->after('asal_kakao');
            }
        });
    }

    public function down(): void
    {
        Schema::table('produk', function (Blueprint $table) {
            $cols = array_values(array_filter([
                'kadar_kakao',
                'asal_kakao',
                'label_badge',
            ], fn (string $c) => Schema::hasColumn('produk', $c)));

            if ($cols !== []) {
                $table->dropColumn($cols);
            }
        });
    }
};
