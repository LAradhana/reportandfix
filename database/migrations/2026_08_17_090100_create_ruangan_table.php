<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ruangan', function (Blueprint $table) {
            $table->id('id_ruangan');

            $table->foreignId('id_gedung')
                ->constrained(
                    table: 'gedung',
                    column: 'id_gedung'
                )
                ->restrictOnDelete();

            // kode yang dipilih pelapor di dropdown, mis. A-201
            $table->string('kode_ruangan')
                ->unique();

            $table->string('nama_ruangan');

            $table->unsignedTinyInteger('lantai');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ruangan');
    }
};
