<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan', function (Blueprint $table) {

            $table->id('id_laporan');

            $table->string('nomor_tiket')
                ->unique();

            // pelapor
            $table->foreignId('id_user')
                ->constrained(
                    table: 'users',
                    column: 'id_user'
                )
                ->restrictOnDelete();

            $table->foreignId('id_ruangan')
                ->constrained(
                    table: 'ruangan',
                    column: 'id_ruangan'
                )
                ->restrictOnDelete();

            // kosong = pelapor memilih "Lainnya" (barang tidak terdaftar)
            $table->foreignId('id_barang')
                ->nullable()
                ->constrained(
                    table: 'barang',
                    column: 'id_barang'
                )
                ->nullOnDelete();

            $table->foreignId('id_kategori')
                ->constrained(
                    table: 'kategori',
                    column: 'id_kategori'
                )
                ->restrictOnDelete();

            // diisi admin saat menugaskan
            $table->foreignId('id_teknisi')
                ->nullable()
                ->constrained(
                    table: 'users',
                    column: 'id_user'
                )
                ->nullOnDelete();

            $table->text('deskripsi');

            $table->foreignId('id_status')
                ->nullable()
                ->constrained(
                    table: 'status_laporan',
                    column: 'id_status'
                )
                ->nullOnDelete();

            $table->string('prioritas')
                ->nullable(); // rendah, sedang, tinggi

            $table->text('alasan_penolakan')
                ->nullable();

            // hasil pemeriksaan manual oleh admin (kosong = belum diperiksa)
            $table->string('kelengkapan_data')
                ->nullable(); // lengkap, tidak_lengkap

            $table->string('hasil_pemeriksaan')
                ->nullable(); // layak, tidak_layak

            $table->text('catatan_pemeriksaan')
                ->nullable();

            $table->boolean('tampilkan_catatan')
                ->default(false); // catatan pemeriksaan ditampilkan ke pelapor atau tidak

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan');
    }
};