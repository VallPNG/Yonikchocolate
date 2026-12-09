<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengguna', function (Blueprint $table) {
            if (! Schema::hasColumn('pengguna', 'email')) {
                $table->string('email', 100)->nullable()->unique()->after('username');
            }
            if (! Schema::hasColumn('pengguna', 'alamat')) {
                $table->text('alamat')->nullable()->after('no_telepon');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pengguna', function (Blueprint $table) {
            if (Schema::hasColumn('pengguna', 'email')) {
                $table->dropUnique(['email']);
                $table->dropColumn('email');
            }
            if (Schema::hasColumn('pengguna', 'alamat')) {
                $table->dropColumn('alamat');
            }
        });
    }
};
