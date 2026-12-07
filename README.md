# Report & Fix

Aplikasi web helpdesk dan tracking kerusakan fasilitas kampus (tugas mata kuliah Rekayasa Perangkat Lunak, Unsrat).
Nama yang tampil di aplikasi: Helpdesk Fasilitas Kampus, diatur lewat `APP_NAME`.
Basisnya kode LaporInfra (github.com/fadlyproduktif-gif/LaporInfra, remote `upstream`), lalu diubah sesuai proposal di `docs/proposal.pdf`.
Repo kerja: github.com/LAradhana/reportandfix (remote `origin`). Tidak ada push ke `upstream`.
Target: 5 fitur Must dan fitur tambahan selesai, skenario demo berjalan. Tidak ada pembagian per hari atau per sprint; pengerjaan berurutan sampai selesai.
Jadwal mingguan/sprint di `docs/keputusan-project.md` adalah jadwal proposal, bukan rencana pengerjaan.

## Stack
- Laravel 13, PHP 8.3, Blade, Tailwind CSS, Vite, MySQL
- Lingkungan: Windows + Laragon, dijalankan dengan `php artisan serve`
- Demo lokal; ponsel mengakses lewat IP laptop di Wi-Fi yang sama (`php artisan serve --host=0.0.0.0`)

## Peran (tiga saja)
- `pelapor`: mahasiswa/dosen/staf. Membuat laporan, melihat riwayat laporan beserta status, alasan penolakan, dan alasan tidak selesai, serta notifikasi lonceng. Tampilan untuk ponsel.
- `admin`: staf Sarpras. Memeriksa laporan masuk secara manual, menolak, menetapkan prioritas, menugaskan teknisi, mengubah peran akun, mengelola gedung, ruangan, kategori, dan barang, melihat statistik dan kinerja teknisi, serta notifikasi lonceng. Tampilan untuk desktop.
- `teknisi`: melihat dashboard, tugas miliknya, riwayat laporan, dan notifikasi lonceng; memulai perbaikan; mengunggah foto bukti atau menandai Tidak Selesai. Tampilan untuk ponsel.

Akun dibuat lewat registrasi mandiri (nama, email, password; tanpa verifikasi email) dan selalu menjadi `pelapor`.
Admin yang mengubah peran menjadi teknisi/admin (admin tidak bisa mengubah perannya sendiri). Admin utama dibuat oleh seeder dari `.env`; akun contoh teknisi/pelapor dari seeder hanya dibuat di lingkungan lokal. Login cukup email + password. Sesi berakhir setelah 5 menit tanpa aktivitas (`SESSION_LIFETIME`).

## Alur status laporan
- Dilaporkan → Ditugaskan → Diproses → Selesai
- Dilaporkan → Ditolak (alasan wajib diisi)
- Diproses → Tidak Selesai (alasan wajib diisi)

Setiap perubahan status wajib tercatat di tabel riwayat (status, catatan, diubah_oleh, waktu).

## Aturan bisnis
- BR-01: membuat laporan harus login.
- BR-02: teknisi hanya melihat laporan yang `teknisi_id`-nya miliknya: daftar tugas berisi yang Ditugaskan/Diproses, riwayat berisi yang Selesai/Tidak Selesai.
- BR-03: laporan Selesai saat teknisi mengunggah foto bukti. Tidak ada konfirmasi pelapor; kalau barang masih rusak, pelapor membuat laporan baru.
- BR-04: setiap teknisi maksimal 3 tugas aktif (Ditugaskan/Diproses). Teknisi yang penuh tidak bisa ditugaskan; slot terbuka lagi saat laporan Selesai atau Tidak Selesai.
- BR-05: laporan Tidak Selesai wajib disertai alasan dan diberitahukan ke admin dan pelapor lewat lonceng. Admin bisa menandai barangnya dihapus: barang tidak muncul lagi di daftar dan dropdown, tetapi laporan lama tetap menampilkan nama barangnya.

## Fitur Must
- FR-01: login + pembatasan akses per peran (middleware; akses ke halaman peran lain → 403).
- FR-02: lapor lewat `/lapor`, ruangan dipilih dari dropdown ruangan yang terdaftar, lalu barang dari dropdown barang di ruangan itu (ada pilihan "Lainnya" untuk kerusakan yang tidak terdaftar), kategori (otomatis mengikuti kategori barang; dipilih sendiri hanya bila barangnya "Lainnya"), deskripsi, foto JPG/PNG maks. 5 MB. Disimpan dengan nomor tiket, status Dilaporkan.
- FR-03: admin memeriksa laporan masuk (yang belum diteruskan) secara manual: daftar periksa, hasil pemeriksaan, catatan yang bisa ditampilkan ke pelapor. Lalu menolak dengan alasan (wajib, dibaca pelapor), atau memilih prioritas (rendah/sedang/tinggi) + teknisi yang masih punya slot → Ditugaskan.
- FR-04: teknisi Mulai Perbaikan → Diproses; unggah foto bukti + catatan (foto wajib) → Selesai, atau tandai Tidak Selesai + alasan (wajib).
- FR-05: pelapor melihat riwayat laporannya; tiap laporan bisa dibuka (dropdown) untuk melihat riwayat status, alasan penolakan, dan alasan tidak selesai (tanpa tombol konfirmasi).
- Pendukung: admin menambah dan menghapus ruangan (ruangan yang sudah punya laporan tidak bisa dihapus). Gedung ditambah dan dihapus langsung dari dropdown gedung di form ruangan (ikon + dan −); gedung yang masih punya ruangan tidak bisa dihapus.
- Pendukung: registrasi mandiri (menjadi pelapor) dan halaman Data Akun untuk admin (daftar akun, ubah peran).

## Fitur tambahan
- Data barang: admin mendaftarkan barang per ruangan dengan kategori dan nomor urut (mis. Meja 1 s.d. Meja 30). Banyak barang bisa ditambah sekaligus: nama + jumlah, nomor urut otomatis melanjutkan nomor terakhir; nomor barang yang ditandai dihapus tidak dipakai ulang. Kategori barang sama dengan kategori laporan, termasuk "Lainnya" untuk barang yang tidak masuk kategori lain. Kategori ditambah dan dihapus langsung dari dropdown kategori di form barang (ikon + dan −); "Lainnya" dan kategori yang sudah dipakai barang atau laporan tidak bisa dihapus. Daftar barang bertingkat: pilih ruangan → kartu kategori → barang dikelompokkan per nama (mis. Meja · 30 unit), dibuka untuk melihat nomornya, bisa diurutkan dari nomor kecil atau besar. Admin bisa menandai barang dihapus, kecuali barang yang masih punya laporan aktif (Dilaporkan/Ditugaskan/Diproses).
- Notifikasi lonceng (dalam aplikasi, semua peran): ikon lonceng, jumlah belum dibaca, daftar notifikasi.
- Teknisi: dashboard ringkas dan riwayat laporan (Selesai/Tidak Selesai).
- Admin: tindak lanjut laporan Tidak Selesai (tandai barang dihapus jika memungkinkan).
- Admin: statistik, yaitu total laporan per status (Dilaporkan, Ditugaskan, Diproses, Selesai, Ditolak, Tidak Selesai); untuk laporan Selesai ditampilkan teknisi yang mengerjakan dan lama pengerjaan (hari).
- Admin: kinerja per teknisi, yaitu jumlah selesai, jumlah tidak selesai, total jam pengerjaan, rata-rata waktu pengerjaan per laporan (dihitung dari Mulai Perbaikan sampai Selesai). Tampil saat data teknisi dibuka.

Hanya fitur Must dan fitur tambahan ini yang dikerjakan.

## Notifikasi email
Laravel Mail bawaan; mode log saat pengembangan, Gmail SMTP saat demo.
- Laporan baru masuk → email ke admin.
- Admin menugaskan teknisi → email ke teknisi itu.
- Teknisi selesai → email ke pelapor. Admin tidak mendapat email; cukup terlihat di aplikasi (status Selesai, slot teknisi terbuka).

Kredensial SMTP diisi sendiri di `.env`.
Email dikirim lewat antrean (tabel `jobs`) supaya tombol tidak menunggu Gmail: jalankan `php artisan queue:work` di terminal terpisah selama aplikasi dipakai. Tautan di email memakai `APP_URL`.

## Notifikasi lonceng
Notifikasi database bawaan Laravel.
- Laporan baru masuk → admin.
- Admin menugaskan teknisi → teknisi itu dan pelapor.
- Admin menolak laporan → pelapor.
- Teknisi selesai → pelapor.
- Teknisi menandai Tidak Selesai → admin dan pelapor (hanya lonceng, tanpa email).

## Tabel (sesuai ERD proposal)
users (role: pelapor/admin/teknisi), gedung (nama_gedung unik), ruangan (kode_ruangan unik), barang (ruangan_id, kategori_id, nama_barang, nomor_urut, tanda dihapus), kategori (nama_kategori unik, termasuk "Lainnya"),
laporan (nomor_tiket, ruangan_id, barang_id nullable = "Lainnya", kategori_id, pelapor_id, teknisi_id nullable, status, prioritas, alasan_penolakan, hasil pemeriksaan admin),
foto_laporan (jenis: kerusakan/perbaikan, path_file), riwayat_status, notifications (bawaan Laravel).
Status: Dilaporkan, Ditugaskan, Diproses, Selesai, Ditolak, Tidak Selesai.
Tabel/kode LaporInfra yang setara dipakai ulang (mis. history_laporan untuk riwayat), bukan dibuat baru.

## Yang tidak dikerjakan
QR code (diganti dropdown ruangan), konfirmasi pelapor, verifikasi email, login Google, peta Leaflet, grafik Chart.js, notifikasi push, notifikasi email selain tiga di atas, aplikasi mobile, ekspor statistik, chat, rating, penutupan tiket otomatis.
Fitur LaporInfra yang tidak ada di daftar Must atau fitur tambahan dihapus.

## Cara kerja
- Setiap perubahan diawali rencana singkat (file mana, apa yang diubah) dan dikerjakan setelah disetujui.
- Satu tugas kecil per langkah; setiap langkah dites di browser lalu di-commit.
- Kode yang sudah ada di repo dipakai ulang; kode baru sesedikit mungkin. Tidak ada fitur, paket, atau abstraksi di luar yang diminta.
- Autentikasi memakai auth bawaan Laravel, bukan sistem buatan sendiri. Password selalu di-hash.
- Semua input divalidasi di server (Form Request atau `$request->validate`).
- Perubahan dijelaskan dengan bahasa sederhana; kode harus bisa dijelaskan saat demo.
- Perintah yang menghapus data (`migrate:fresh`, `db:wipe`) tidak dijalankan tanpa konfirmasi.

## Skenario demo (harus jalan dari awal sampai akhir)
Pelapor memilih Ruang A-201 di dropdown → lapor AC rusak + foto → admin set prioritas Tinggi dan tugaskan teknisi →
teknisi mulai dan unggah foto bukti → laporan Selesai, pelapor menerima email. Satu laporan lain ditolak dengan alasan.
Test case TC-01 s.d. TC-13 ada di proposal bagian 10.3 (TC-03, TC-09, dan TC-10 disesuaikan dengan keputusan di atas).
