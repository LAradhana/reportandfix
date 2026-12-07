<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Ruangan;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    /**
     * Barang contoh per ruangan: [nama barang, kategori, jumlah].
     * Jumlah 30 → Meja 1 s.d. Meja 30 (nomor urut otomatis).
     */
    public function run(): void
    {
        $data = [
            'A-105' => [
                ['AC', 'AC', 1],
                ['Proyektor', 'Multimedia', 1],
                ['Meja', 'Perabot', 20],
            ],
            'A-201' => [
                ['AC', 'AC', 2],
                ['Proyektor', 'Multimedia', 1],
                ['Lampu', 'Listrik', 4],
                ['Meja', 'Perabot', 30],
                ['Dispenser', 'Lainnya', 1],
            ],
            'B-105' => [
                ['AC', 'AC', 2],
                ['Proyektor', 'Multimedia', 1],
                ['Komputer', 'Jaringan & TI', 20],
                ['Router', 'Jaringan & TI', 1],
            ],
            'C-302' => [
                ['AC', 'AC', 1],
                ['Meja', 'Perabot', 8],
                ['Printer', 'Multimedia', 1],
            ],
            'PUS-101' => [
                ['AC', 'AC', 3],
                ['Rak Buku', 'Perabot', 10],
                ['Komputer', 'Jaringan & TI', 4],
            ],
            'AUD-101' => [
                ['AC', 'AC', 4],
                ['Proyektor', 'Multimedia', 1],
                ['Sound System', 'Multimedia', 1],
                ['Kursi', 'Perabot', 30],
            ],
        ];

        $kategori = Kategori::pluck('id_kategori', 'nama_kategori');

        foreach ($data as $kodeRuangan => $daftarBarang) {
            $idRuangan = Ruangan::where('kode_ruangan', $kodeRuangan)->value('id_ruangan');

            foreach ($daftarBarang as [$nama, $namaKategori, $jumlah]) {
                for ($nomor = 1; $nomor <= $jumlah; $nomor++) {
                    // withTrashed: seeder bisa dijalankan ulang tanpa bentrok dengan barang yang ditandai dihapus
                    Barang::withTrashed()->firstOrCreate(
                        ['id_ruangan' => $idRuangan, 'nama_barang' => $nama, 'nomor_urut' => $nomor],
                        ['id_kategori' => $kategori[$namaKategori]]
                    );
                }
            }
        }
    }
}
