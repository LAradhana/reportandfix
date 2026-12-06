<?php

namespace Database\Seeders;

use App\Models\StatusLaporan;
use Illuminate\Database\Seeder;

class StatusLaporanSeeder extends Seeder
{
    /**
     * Urutan penting: id 1 s.d. 6 dipakai di kode.
     * 1 Dilaporkan, 2 Ditugaskan, 3 Diproses, 4 Selesai, 5 Ditolak, 6 Tidak Selesai.
     */
    public function run(): void
    {
        $data = [
            'Dilaporkan',
            'Ditugaskan',
            'Diproses',
            'Selesai',
            'Ditolak',
            'Tidak Selesai',
        ];

        foreach ($data as $nama) {
            StatusLaporan::firstOrCreate([
                'nama_status' => $nama,
            ]);
        }
    }
}
