<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kategori', function (Blueprint $table) {
            if (! Schema::hasColumn('kategori', 'id_admin')) {
                $table->unsignedInteger('id_admin')->nullable()->after('id_kategori');
                $table->foreign('id_admin')
                    ->references('id_pengguna')
                    ->on('pengguna')
                    ->nullOnDelete();
            }

            if (! Schema::hasColumn('kategori', 'sub_label')) {
                $table->string('sub_label', 100)->nullable()->after('nama_kategori');
            }

            if (! Schema::hasColumn('kategori', 'ikon_karakter')) {
                $table->enum('ikon_karakter', ['bar', 'truffle', 'drink', 'hamper'])
                    ->default('bar')
                    ->after('deskripsi');
            }

            if (! Schema::hasColumn('kategori', 'status')) {
                $table->enum('status', ['aktif', 'nonaktif'])
                    ->default('aktif')
                    ->after('ikon_karakter');
            }

            if (! Schema::hasColumn('kategori', 'dibuat_pada')) {
                $table->dateTime('dibuat_pada')->useCurrent()->after('status');
            }

            if (! Schema::hasColumn('kategori', 'diubah_pada')) {
                $table->dateTime('diubah_pada')->useCurrent()->useCurrentOnUpdate()->after('dibuat_pada');
            }
        });

        // Pastikan nama_kategori unik dan deskripsi tidak null pada skema baru
        Schema::table('kategori', function (Blueprint $table) {
            $table->unique('nama_kategori', 'kategori_nama_kategori_unique');
        });

        // Ubah foreign key id_kategori pada tabel produk menjadi ON DELETE RESTRICT (ERD Safeguard)
        Schema::table('produk', function (Blueprint $table) {
            $table->dropForeign(['id_kategori']);
            $table->foreign('id_kategori')
                ->references('id_kategori')
                ->on('kategori')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('produk', function (Blueprint $table) {
            $table->dropForeign(['id_kategori']);
            $table->foreign('id_kategori')
                ->references('id_kategori')
                ->on('kategori')
                ->cascadeOnDelete();
        });

        Schema::table('kategori', function (Blueprint $table) {
            $table->dropUnique('kategori_nama_kategori_unique');
            $table->dropForeign(['id_admin']);
            $table->dropColumn([
                'id_admin',
                'sub_label',
                'ikon_karakter',
                'status',
                'dibuat_pada',
                'diubah_pada',
            ]);
        });
    }
};
