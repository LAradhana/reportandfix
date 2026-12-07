<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\StatusLaporan;
use App\Models\HistoryLaporan;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'nomor_tiket',
    'id_user',
    'id_ruangan',
    'id_barang',
    'id_kategori',
    'id_teknisi',
    'deskripsi',
    'id_status',
    'prioritas',
    'alasan_penolakan',
    'kelengkapan_data',
    'hasil_pemeriksaan',
    'catatan_pemeriksaan',
    'tampilkan_catatan',
])]

class Laporan extends Model
{
    protected  $table = 'laporan';
    protected $primaryKey = 'id_laporan';

    protected function casts(): array
    {
        return [
            'tampilkan_catatan' => 'boolean',
        ];
    }

    // pelapor yang membuat laporan
    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'id_user',
            'id_user',
        );
    }

    // teknisi yang ditugaskan admin (boleh kosong)
    public function teknisi(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'id_teknisi',
            'id_user',
        );
    }

    public function ruangan(): BelongsTo
    {
        return $this->belongsTo(
            Ruangan::class,
            'id_ruangan',
            'id_ruangan',
        );
    }

    // barang yang rusak (kosong = "Lainnya");
    // withTrashed: barang yang sudah ditandai dihapus tetap terbaca di laporan lama
    public function barang(): BelongsTo
    {
        return $this->belongsTo(
            Barang::class,
            'id_barang',
            'id_barang',
        )->withTrashed();
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(
            Kategori::class,
            'id_kategori',
            'id_kategori',
        );
    }

    public function statusLaporan(): BelongsTo
    {
        return $this->belongsTo(
            StatusLaporan::class,
            'id_status',
            'id_status',
        );
    }

    public function history(): HasMany
    {
        return $this->hasMany(
            HistoryLaporan::class,
            'id_laporan',
            'id_laporan',
        );
    }

    public function foto(): HasMany
    {
        return $this->hasMany(
            FotoLaporan::class,
            'id_laporan',
            'id_laporan',
        );
    }

    // Waktu Mulai Perbaikan = riwayat terakhir berstatus Diproses (3)
    public function waktuMulai()
    {
        return $this->history->where('id_status', 3)->last()?->created_at;
    }

    // Waktu Selesai = riwayat terakhir berstatus Selesai (4)
    public function waktuSelesai()
    {
        return $this->history->where('id_status', 4)->last()?->created_at;
    }

    // Lama pengerjaan dalam menit, dari Mulai Perbaikan sampai Selesai.
    // Dipakai statistik dashboard dan kinerja teknisi. Null bila salah satu waktu tidak ada.
    public function lamaPengerjaanMenit(): ?float
    {
        $mulai = $this->waktuMulai();
        $selesai = $this->waktuSelesai();

        return $mulai && $selesai ? $mulai->diffInMinutes($selesai) : null;
    }
}
