<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Satu admin utama, ditambah akun contoh (teknisi dan pelapor) khusus di lingkungan lokal.
     * Di server (APP_ENV bukan local) akun contoh tidak dibuat, karena password-nya tertulis di kode;
     * akun asli dibuat lewat registrasi, lalu admin mengubah perannya di Data Akun.
     * Password otomatis di-hash oleh cast 'hashed' di model User.
     */
    public function run(): void
    {
        if (app()->environment('local')) {
            $password = 'password';

            $data = [
                // bidang keahlian teknisi ditulis di nama (ERD tidak punya kolom bidang)
                ['nama_user' => 'Budi Santoso (AC)', 'email' => 'budi@reportfix.test', 'role' => 'teknisi'],
                ['nama_user' => 'Joni Putra (Multimedia)', 'email' => 'joni@reportfix.test', 'role' => 'teknisi'],

                ['nama_user' => 'Andi Rahman', 'email' => 'andi@reportfix.test', 'role' => 'pelapor'],
                ['nama_user' => 'Dewi Lestari', 'email' => 'dewi@reportfix.test', 'role' => 'pelapor'],
            ];

            foreach ($data as $akun) {
                User::updateOrCreate(
                    ['email' => $akun['email']],
                    [
                        'nama_user' => $akun['nama_user'],
                        'password' => $password,
                        'role' => $akun['role'],
                    ]
                );
            }
        }

        // Admin utama: email dan password diambil dari .env (ADMIN_EMAIL, ADMIN_PASSWORD),
        // jadi password asli tidak tertulis di kode.
        $adminEmail = config('app.admin_utama');
        $adminPassword = env('ADMIN_PASSWORD');

        if (empty($adminEmail) || empty($adminPassword)) {
            throw new \RuntimeException('Isi ADMIN_EMAIL dan ADMIN_PASSWORD di file .env dulu, lalu jalankan seeder lagi.');
        }

        User::updateOrCreate(
            ['email' => $adminEmail],
            [
                'nama_user' => 'Luhung',
                'password' => $adminPassword,
                'role' => 'admin',
            ]
        );
    }
}
