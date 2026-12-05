<?php

namespace Database\Seeders;

use App\Models\Gedung;
use App\Models\Ruangan;
use Illuminate\Database\Seeder;

class RuanganSeeder extends Seeder
{
    // Data gedung dan ruangan untuk demo (ruangan yang muncul di mockup proposal)
    public function run(): void
    {
        $data = [
            ['kode_gedung' => 'A', 'nama_gedung' => 'Gedung A', 'ruangan' => [
                ['kode_ruangan' => 'A-105', 'nama_ruangan' => 'Ruang Kuliah', 'lantai' => 1],
                ['kode_ruangan' => 'A-201', 'nama_ruangan' => 'Ruang Kuliah', 'lantai' => 2],
            ]],
            ['kode_gedung' => 'B', 'nama_gedung' => 'Gedung B', 'ruangan' => [
                ['kode_ruangan' => 'B-105', 'nama_ruangan' => 'Laboratorium Komputer', 'lantai' => 1],
            ]],
            ['kode_gedung' => 'C', 'nama_gedung' => 'Gedung C', 'ruangan' => [
                ['kode_ruangan' => 'C-302', 'nama_ruangan' => 'Ruang Dosen', 'lantai' => 3],
            ]],
            ['kode_gedung' => 'PUS', 'nama_gedung' => 'Gedung Perpustakaan', 'ruangan' => [
                ['kode_ruangan' => 'PUS-101', 'nama_ruangan' => 'Perpustakaan', 'lantai' => 1],
            ]],
            ['kode_gedung' => 'AUD', 'nama_gedung' => 'Gedung Auditorium', 'ruangan' => [
                ['kode_ruangan' => 'AUD-101', 'nama_ruangan' => 'Auditorium', 'lantai' => 1],
            ]],
        ];

        foreach ($data as $g) {
            $gedung = Gedung::updateOrCreate(
                ['kode_gedung' => $g['kode_gedung']],
                ['nama_gedung' => $g['nama_gedung']]
            );

            foreach ($g['ruangan'] as $r) {
                Ruangan::updateOrCreate(
                    ['kode_ruangan' => $r['kode_ruangan']],
                    [
                        'id_gedung' => $gedung->id_gedung,
                        'nama_ruangan' => $r['nama_ruangan'],
                        'lantai' => $r['lantai'],
                    ]
                );
            }
        }
    }
}
