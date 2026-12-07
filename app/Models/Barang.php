<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'id_ruangan',
    'id_kategori',
    'nama_barang',
    'nomor_urut',
])]
class Barang extends Model
{
    // delete() hanya mengisi deleted_at (tanda dihapus), data tidak hilang
    use SoftDeletes;

    protected $table = 'barang';
    protected $primaryKey = 'id_barang';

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

    public function laporan(): HasMany
    {
        return $this->hasMany(
            Laporan::class,
            'id_barang',
            'id_barang',
        );
    }

    // nama lengkap untuk ditampilkan, mis. "Meja 7"
    public function getNamaLengkapAttribute(): string
    {
        return $this->nama_barang . ' ' . $this->nomor_urut;
    }
}
