<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Akun demo. Admin dan teknisi tidak bisa mendaftar sendiri,
     * jadi akunnya dibuat di sini.
     * Password otomatis di-hash oleh cast 'hashed' di model User.
     */
    public function run(): void
    {
        $password = 'password';

        $data = [
            ['nama_user' => 'Admin Sarpras', 'email' => 'admin@reportfix.test', 'role' => 'admin'],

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
}
