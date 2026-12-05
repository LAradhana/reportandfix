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
    'id_kategori',
    'id_teknisi',
    'deskripsi',
    'id_status',
    'prioritas',
    'alasan_penolakan',
])]

class Laporan extends Model
{
    protected  $table = 'laporan';
    protected $primaryKey = 'id_laporan';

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
}
