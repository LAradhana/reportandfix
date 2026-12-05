<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('foto_laporan', function (Blueprint $table) {
            $table->id('id_foto');

            $table->foreignId('id_laporan')
                ->constrained(
                    table: 'laporan',
                    column: 'id_laporan'
                )
                ->cascadeOnDelete();

            $table->string('jenis'); // kerusakan (dari pelapor) atau perbaikan (dari teknisi)

            $table->string('path_file');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('foto_laporan');
    }
};
