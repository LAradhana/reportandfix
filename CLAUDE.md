# Report & Fix — konteks proyek

Aplikasi web helpdesk dan tracking kerusakan fasilitas kampus (tugas mata kuliah Rekayasa Perangkat Lunak, Unsrat).
Basisnya kode LaporInfra (github.com/fadlyproduktif-gif/LaporInfra, remote `upstream`), lalu diubah sesuai proposal di `docs/proposal.pdf`.
Repo kerja: github.com/LAradhana/reportandfix (remote `origin`). Jangan pernah push ke `upstream`.
Target: 5 fitur Must selesai dalam 3 hari.

## Stack
- Laravel 13, PHP 8.3, Blade, Tailwind CSS, Vite, MySQL
- Lingkungan: Windows + Laragon, dijalankan dengan `php artisan serve`
- Demo lokal; ponsel mengakses lewat IP laptop di Wi-Fi yang sama (`php artisan serve --host=0.0.0.0`)

## Peran (tiga saja)
- `pelapor`: mahasiswa/dosen/staf. Membuat laporan, melihat status, mengonfirmasi selesai. Tampilan untuk ponsel.
- `admin`: staf Sarpras. Memverifikasi, menolak, menetapkan prioritas, menugaskan teknisi. Tampilan untuk desktop.
- `teknisi`: melihat tugas miliknya, memulai perbaikan, mengunggah foto bukti. Tampilan untuk ponsel.
Akun admin dan teknisi dibuat lewat seeder/admin, bukan registrasi mandiri. Login cukup email + password.

## Alur status laporan
Dilaporkan → Ditugaskan → Diproses → Menunggu Konfirmasi → Selesai
Dilaporkan → Ditolak (alasan wajib diisi)
Setiap perubahan status WAJIB ditulis ke tabel riwayat (status, catatan, diubah_oleh, waktu).

## Aturan bisnis
- BR-01: membuat laporan harus login. Belum login → ke halaman login → kembali ke formulir ruangan yang dipindai.
- BR-02: teknisi hanya melihat laporan yang `teknisi_id`-nya miliknya dan sudah Ditugaskan/Diproses.
- BR-03: laporan baru bisa Selesai setelah teknisi mengunggah foto bukti DAN pelapor menekan konfirmasi. Tombol konfirmasi hanya tampil saat status Menunggu Konfirmasi.

## Fitur Must (hanya ini yang dikerjakan)
- FR-01: login + pembatasan akses per peran (middleware; akses ke halaman peran lain → 403).
- FR-02: lapor lewat URL `/lapor/{kode_ruangan}` (isi QR code), lokasi terisi otomatis, kategori, deskripsi, foto JPG/PNG maks. 5 MB. Simpan dengan nomor tiket, status Dilaporkan.
- FR-03: admin menolak dengan alasan, atau memilih prioritas (rendah/sedang/tinggi) + teknisi → Ditugaskan.
- FR-04: teknisi Mulai Perbaikan → Diproses; unggah foto bukti + catatan (foto wajib) → Menunggu Konfirmasi.
- FR-05: pelapor melihat daftar laporannya + riwayat status, lalu konfirmasi → Selesai.
- Pendukung: halaman daftar QR per ruangan (paket `simplesoftwareio/simple-qrcode`). Kalau waktu habis, data ruangan cukup dari seeder.

## Tabel (sesuai ERD proposal)
users (role: pelapor/admin/teknisi), gedung, ruangan (kode_ruangan unik), kategori,
laporan (nomor_tiket, ruangan_id, kategori_id, pelapor_id, teknisi_id nullable, status, prioritas, alasan_penolakan),
foto_laporan (jenis: kerusakan/perbaikan, path_file), riwayat_status.
Pakai ulang tabel/kode LaporInfra yang setara (mis. history_laporan untuk riwayat) daripada membuat baru.

## Yang TIDAK dikerjakan
Login Google, peta Leaflet, grafik Chart.js, notifikasi email/push, aplikasi mobile, ekspor statistik, chat, rating, penutupan tiket otomatis.
Hapus fitur LaporInfra yang tidak ada di daftar Must.

## Cara bekerja
- Sebelum mengedit, jelaskan dulu rencana singkat (file mana, apa yang diubah) dan tunggu persetujuan.
- Kerjakan satu tugas kecil per langkah, lalu berhenti agar bisa dites di browser dan di-commit.
- Pakai ulang kode yang sudah ada di repo; tulis kode baru sesedikit mungkin. Jangan menambah fitur, paket, atau abstraksi yang tidak diminta.
- Jangan membuat sistem autentikasi sendiri; pakai auth bawaan Laravel. Password selalu di-hash.
- Validasi semua input di server (Form Request atau `$request->validate`).
- Jelaskan perubahan dengan bahasa sederhana; saya harus bisa menjelaskan kodenya saat demo.
- Jangan menjalankan perintah yang menghapus data (`migrate:fresh`, `db:wipe`) tanpa bertanya dulu.

## Skenario demo (harus jalan dari awal sampai akhir)
Pelapor scan QR Ruang A-201 → lapor AC rusak + foto → admin set prioritas Tinggi dan tugaskan teknisi →
teknisi mulai dan unggah foto bukti → pelapor konfirmasi Selesai. Satu laporan lain ditolak dengan alasan.
Test case TC-01 s.d. TC-13 ada di proposal bagian 10.3.
