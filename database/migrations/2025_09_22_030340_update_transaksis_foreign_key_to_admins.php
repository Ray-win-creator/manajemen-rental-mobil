<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            // Hapus foreign key lama
            $table->dropForeign(['auth_id']);
            
            // Ubah nama kolom auth_id menjadi admin_id
            $table->renameColumn('auth_id', 'admin_id');
            
            // Tambah foreign key baru ke tabel admins
            $table->foreign('admin_id')->references('id')->on('admins')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            // Hapus foreign key baru
            $table->dropForeign(['admin_id']);
            
            // Ubah nama kolom admin_id menjadi auth_id
            $table->renameColumn('admin_id', 'auth_id');
            
            // Tambah foreign key lama ke tabel auth
            $table->foreign('auth_id')->references('id')->on('auth')->onDelete('cascade');
        });
    }
};
