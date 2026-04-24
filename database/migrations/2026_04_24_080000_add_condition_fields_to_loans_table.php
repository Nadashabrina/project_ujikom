<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            if (!Schema::hasColumn('loans', 'jumlah_baik')) {
                $table->integer('jumlah_baik')->default(0)->after('jumlah');
            }
            if (!Schema::hasColumn('loans', 'jumlah_rusak')) {
                $table->integer('jumlah_rusak')->default(0)->after('jumlah_baik');
            }
            if (!Schema::hasColumn('loans', 'jumlah_hilang')) {
                $table->integer('jumlah_hilang')->default(0)->after('jumlah_rusak');
            }
            // Ensure denda_status has the requested values
            // Note: Since denda_status might already exist as enum or string, we just ensure it's there
            if (!Schema::hasColumn('loans', 'denda_status')) {
                $table->enum('denda_status', ['belum_lunas', 'lunas'])->default('lunas')->after('denda');
            }
        });
    }

    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->dropColumn(['jumlah_baik', 'jumlah_rusak', 'jumlah_hilang']);
        });
    }
};
