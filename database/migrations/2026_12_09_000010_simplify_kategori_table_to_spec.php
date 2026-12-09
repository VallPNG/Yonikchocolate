<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kategori', function (Blueprint $table) {
            if (Schema::hasColumn('kategori', 'id_admin')) {
                $table->dropForeign(['id_admin']);
            }

            $columnsToDrop = array_values(array_filter([
                'id_admin',
                'sub_label',
                'ikon_karakter',
                'status',
                'dibuat_pada',
                'diubah_pada',
            ], fn (string $col) => Schema::hasColumn('kategori', $col)));

            if ($columnsToDrop !== []) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }

    public function down(): void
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
                $table->enum('ikon_karakter', ['bar', 'truffle', 'drink', 'hamper'])->default('bar')->after('deskripsi');
            }
            if (! Schema::hasColumn('kategori', 'status')) {
                $table->enum('status', ['aktif', 'nonaktif'])->default('aktif')->after('ikon_karakter');
            }
            if (! Schema::hasColumn('kategori', 'dibuat_pada')) {
                $table->dateTime('dibuat_pada')->useCurrent()->after('status');
            }
            if (! Schema::hasColumn('kategori', 'diubah_pada')) {
                $table->dateTime('diubah_pada')->useCurrent()->useCurrentOnUpdate()->after('dibuat_pada');
            }
        });
    }
};
