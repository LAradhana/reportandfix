<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barang', function (Blueprint $table) {
            $table->id('id_barang');

            // barang ikut terhapus kalau ruangannya dihapus
            // (ruangan yang punya laporan tidak bisa dihapus)
            $table->foreignId('id_ruangan')
                ->constrained(
                    table: 'ruangan',
                    column: 'id_ruangan'
                )
                ->cascadeOnDelete();

            $table->foreignId('id_kategori')
                ->constrained(
                    table: 'kategori',
                    column: 'id_kategori'
                )
                ->restrictOnDelete();

            $table->string('nama_barang');           // mis. Meja
            $table->unsignedSmallInteger('nomor_urut'); // mis. 7 → "Meja 7"

            // tidak boleh ada dua "Meja 7" di ruangan yang sama
            $table->unique(['id_ruangan', 'nama_barang', 'nomor_urut']);

            $table->timestamps();

            // tanda "dihapus" (SoftDeletes): barang hilang dari daftar,
            // tetapi laporan lama tetap bisa menampilkan namanya
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barang');
    }
};
