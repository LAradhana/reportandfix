<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    // Jenis fasilitas sesuai proposal bagian 8.3
    public function run(): void
    {
        $data = [
            'AC',
            'Listrik',
            'Perabot',
            'Multimedia',
            'Jaringan & TI',
            'Lainnya', // barang yang tidak masuk kategori lain
        ];

        foreach ($data as $nama) {
            Kategori::firstOrCreate([
                'nama_kategori' => $nama,
            ]);
        }
    }
}
