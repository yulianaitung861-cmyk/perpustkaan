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
    Schema::create('transaksi', function (Blueprint $table) {
        $table->id('id_transaksi');
        $table->foreignId('id_anggota')->constrained('anggota', 'id_anggota')->onDelete('cascade');
        $table->foreignId('id_buku')->constrained('buku', 'id_buku')->onDelete('cascade');
        $table->date('tanggal_pinjam');
        $table->date('tanggal_kembali');
        $table->enum('status', ['Dipinjam', 'Dikembalikan'])->default('Dipinjam');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
