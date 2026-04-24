<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Rename tools to books
        Schema::rename('tools', 'books');

        // 2. Modify books table columns
        Schema::table('books', function (Blueprint $table) {
            $table->renameColumn('kode_alat', 'kode_buku');
            $table->renameColumn('nama_alat', 'judul_buku');
            $table->renameColumn('merk', 'penulis');
            $table->renameColumn('lokasi', 'penerbit');
            $table->renameColumn('kondisi', 'tahun_terbit');
            $table->renameColumn('harga', 'harga_buku');
            // 'stok' and 'category_id' already exist
        });

        // 3. Update users table
        Schema::table('users', function (Blueprint $table) {
            $table->string('kelas')->nullable()->after('role');
        });

        // 4. Update loans table
        Schema::table('loans', function (Blueprint $table) {
            $table->renameColumn('tool_id', 'book_id');
            // Ensure status logic matches the new requirements if needed
            // Currently has 'status', 'denda', etc.
        });

        // 5. Update roles in users table (Clean up Petugas)
        // Since it's a string, we just ensure existing 'petugas' become 'admin' or handled
        DB::table('users')->where('role', 'petugas')->update(['role' => 'admin']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->renameColumn('book_id', 'tool_id');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('kelas');
        });

        Schema::table('books', function (Blueprint $table) {
            $table->renameColumn('kode_buku', 'kode_alat');
            $table->renameColumn('judul_buku', 'nama_alat');
            $table->renameColumn('penulis', 'merk');
            $table->renameColumn('penerbit', 'lokasi');
            $table->renameColumn('tahun_terbit', 'kondisi');
            $table->renameColumn('harga_buku', 'harga');
        });

        Schema::rename('books', 'tools');
    }
};
