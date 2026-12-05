# Keputusan Final Project: Report & Fix

> File acuan untuk semua prompt berikutnya. Jika ada keputusan baru, perbarui file ini.
> Terakhir diperbarui: 6 Oktober 2026

## 1. Identitas

| Item | Isi |
|---|---|
| Judul | **Report & Fix: Sistem Informasi Helpdesk dan Tracking Kerusakan Fasilitas Kampus Berbasis Web** |
| Mata kuliah | Rekayasa Perangkat Lunak, Tugas 4 (Mid Project) |
| Dosen pengampu | Kenneth Yosua R. Palilingan, S.T., M.T. *(format dikonfirmasi)* |
| Kelas | A-TIK *(dikonfirmasi)* |
| Institusi | Program Studi Teknik Informatika, Jurusan Elektro, Fakultas Teknik, Universitas Sam Ratulangi, Manado, 2026 |
| Output proposal | `proposal/Proposa_ReportAndFix.docx` (format nama sesuai instruksi `Proposa_JudulProject`); diekspor ke PDF sendiri oleh Luhung |

| No | Nama | NIM |
|---|---|---|
| 1 | Muhammad Luhung Aradhana | 230211060093 |
| 2 | Hikaru Elbona Jones | 230211060107 |

## 2. Sumber analisis
- Tugas 1–3 (tulisan tangan): folder `tugas sistem report kerusakan/`
- Instruksi tugas: `Proposal Final Project.pdf`
- Referensi jurnal (15): `referensi/daftar-referensi.md`

## 3. Masalah & solusi (ringkas)
- **Masalah:** pelaporan fasilitas rusak (AC, proyektor, kursi, dll.) masih manual lewat WhatsApp atau datang ke kantor Sarpras, lalu dicatat di buku log. Akibatnya laporan terlewat, penanganan lambat, dan pelapor tidak tahu status perbaikan.
- **Solusi:** aplikasi web helpdesk/ticketing. Pelapor scan QR di ruangan dan mengirim laporan + foto, admin memverifikasi dan menugaskan teknisi, teknisi memperbarui status, dan pelapor memantau serta mengonfirmasi.

## 4. Pengguna (3 peran)

| Peran | Tugas di sistem |
|---|---|
| **Pelapor** (mahasiswa, dosen, staf) | Membuat laporan, memantau status, mengonfirmasi perbaikan selesai |
| **Admin Sarpras** | Memverifikasi laporan, menentukan prioritas, menugaskan teknisi |
| **Teknisi** | Menerima tugas, memperbarui status, mengunggah foto hasil perbaikan |

Manajemen kampus **tidak** dijadikan pengguna (dihapus agar scope realistis).

## 5. Platform & teknologi
- **Platform:** web responsif saja (desktop untuk admin, HP untuk pelapor dan teknisi). **Tidak** ada aplikasi mobile native.
- **QR code:** berisi URL ruangan (mis. `/lapor?ruang=GD-A-201`), dipindai dengan kamera HP bawaan.
- **Stack (final, dikonfirmasi):**
  - Framework: **Laravel** (Blade + Tailwind CSS), login via **Laravel Breeze**
  - Database: **MySQL** (Tugas 2 menyebut PostgreSQL; diganti agar instalasi lebih praktis)
  - Lingkungan lokal: **Laragon** atau XAMPP + Composer
  - Desain: draw.io (UML), dbdiagram.io (ERD), Figma/HTML (mockup)

## 6. Kebutuhan

### Functional Requirements (semua Must)
| ID | Kebutuhan | Aktor |
|---|---|---|
| FR-01 | Sistem menyediakan login dan membatasi akses sesuai peran | Semua |
| FR-02 | Pelapor dapat membuat laporan dengan scan QR ruangan dan upload foto | Pelapor |
| FR-03 | Admin dapat memverifikasi laporan, menentukan prioritas, dan menugaskan teknisi | Admin |
| FR-04 | Teknisi dapat memperbarui status perbaikan dan mengunggah foto bukti | Teknisi |
| FR-05 | Pelapor dapat melihat status laporannya dan mengonfirmasi perbaikan selesai | Pelapor |

### Non-Functional Requirements
| ID | Kategori | Kebutuhan |
|---|---|---|
| NFR-01 | Performance | Halaman dan hasil scan QR dimuat < 3 detik |
| NFR-02 | Security | Password terenkripsi (hash) dan hak akses berbasis peran (RBAC) |
| NFR-03 | Usability | Laporan selesai dibuat dalam maksimal 3 langkah (scan → isi + foto → kirim) |

### Business Rules
| ID | Aturan |
|---|---|
| BR-01 | Hanya akun kampus terdaftar yang dapat membuat laporan |
| BR-02 | Laporan hanya dapat diproses teknisi setelah diverifikasi dan ditugaskan admin |
| BR-03 | Laporan baru dapat ditutup setelah teknisi mengunggah foto bukti dan pelapor mengonfirmasi |

### Alur status laporan
`Dilaporkan → Ditugaskan → Diproses → Menunggu Konfirmasi → Selesai` (atau `Ditolak` oleh admin, alasan wajib diisi)
- Verifikasi + prioritas (Rendah/Sedang/Tinggi) + penugasan teknisi dilakukan admin dalam satu langkah → status `Ditugaskan`
- Teknisi mengunggah foto bukti → `Menunggu Konfirmasi`; pelapor menekan konfirmasi → `Selesai`

### Batasan teknis tambahan
- Foto: JPG/PNG, maks. 5 MB per foto
- Akun admin & teknisi dibuat oleh admin (tidak ada pendaftaran mandiri untuk peran tersebut)
- Belum login saat scan QR → diarahkan ke login, lalu kembali ke formulir ruangan tersebut

### Prioritas MoSCoW
| Prioritas | Fitur |
|---|---|
| **Must** (MVP) | FR-01 s.d. FR-05 |
| **Should** | Admin mengelola data ruangan + cetak QR code |
| **Could** | Notifikasi email |
| **Won't** | Rekap/export statistik, rating kepuasan, chat, push notification, aplikasi mobile native, auto-close tiket |

## 7. Ruang lingkup
- **Termasuk:** pelaporan via QR + foto, verifikasi & penugasan oleh admin, update status oleh teknisi, tracking & konfirmasi oleh pelapor, data ruangan + QR.
- **Tidak termasuk:** transaksi keuangan/pembelian suku cadang, pengadaan aset baru, payroll teknisi, aplikasi mobile native, statistik untuk manajemen, notifikasi push.
- **Batasan:** satu kampus; lokasi berdasarkan gedung/ruangan; hanya pengguna dengan akun terdaftar.

## 8. Model proses
- **Scrum** (dari Tugas 2). Alasan: fleksibel terhadap perubahan kebutuhan, fitur dirilis bertahap sehingga bisa diuji lebih awal, dan ada review di setiap akhir sprint.
- **Product backlog:** PB-01 s.d. PB-09 (lihat `proposal/07.md`); PB-03 (data ruangan + QR) dikerjakan di Sprint 1 karena dibutuhkan FR-02.
- **Jadwal:** 1 minggu proposal + **4 minggu pembangunan sistem**. Tanggal adalah perkiraan, dihitung mulai 6 Oktober 2026.

| Minggu | Perkiraan tanggal | Tahap | Target |
|---|---|---|---|
| 0 | 6–12 Okt | Analisis & desain | Proposal, use case, activity, ERD, mockup |
| 1 | 13–19 Okt | **Sprint 1**: coding | Setup Laravel + DB, login + role (FR-01), data ruangan + QR |
| 2 | 20–26 Okt | **Sprint 2**: coding | Buat laporan QR + foto (FR-02), tracking status pelapor (FR-05 sebagian) |
| 3 | 27 Okt–2 Nov | **Sprint 3**: coding | Verifikasi & penugasan admin (FR-03), update status teknisi (FR-04), konfirmasi selesai (FR-05) |
| 4 | 3–9 Nov | Testing & demo | Eksekusi test case, perbaikan bug, validasi pengguna, persiapan demo |

## 10. Struktur proposal (10 bagian)
> Status 6 Okt 2026: cover + Bagian 1–10 + Daftar Pustaka sudah ada di `proposal/Proposa_ReportAndFix.docx` (32 halaman). Sisa: daftar isi, cek rubrik.
> Test case: TC-01 s.d. TC-10 (fungsional), TC-11 s.d. TC-13 (nonfungsional). Validasi pengguna: SUS, target rata-rata ≥ 68.

0. Cover ✅ *(sudah dibuat)*
1. Judul project dan anggota kelompok
2. Latar belakang masalah (+ 5W1H dari Tugas 1)
3. Tujuan dan manfaat
4. Target pengguna dan stakeholder
5. Ruang lingkup (+ batasan teknis)
6. Kebutuhan fungsional, nonfungsional, business rules, MoSCoW
7. Model proses pengembangan (Scrum + pembagian sprint)
8. Model sistem: use case, activity diagram, ERD, 2–4 mockup
9. MVP dan fitur utama
10. Rencana pengerjaan (timeline + pembagian tugas) dan rencana pengujian (≥ 5 test case + validasi pengguna)
- Daftar pustaka (dari `referensi/daftar-referensi.md`)

## 11. Rancangan sistem (sudah dibuat, folder `rancangan sistem/`)
- `use-case.drawio/.png`: 13 use case (UC-01 s.d. UC-13), aktor Pelapor/Admin Sarpras/Teknisi digeneralisasi ke Pengguna
- `activity.drawio/.png`: 3 swimlane, 2 keputusan (Sudah login? / Laporan valid?)
- `erd.drawio/.png`, `erd.dbml`, `erd-mysql.sql`: 7 tabel (users, gedung, ruangan, kategori, laporan, foto_laporan, riwayat_status)
- `mockup/*.html + .png`: 4 layar
- Generator diagram: `proposal/build/gen-diagrams.js` (render PNG via Chrome headless + viewer draw.io)
- Penjelasan di proposal: `proposal/08.md` (Gambar 8.1–8.7)

## 12. Rencana mockup (4 layar)
1. Form Lapor (mobile)
2. Tracking Status (mobile)
3. Dashboard Admin (desktop)
4. Daftar Tugas Teknisi (mobile)
