<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'id_gedung',
    'kode_ruangan',
    'nama_ruangan',
    'lantai',
])]

class Ruangan extends Model
{
    protected $table = 'ruangan';
    protected $primaryKey = 'id_ruangan';

    public function gedung(): BelongsTo
    {
        return $this->belongsTo(
            Gedung::class,
            'id_gedung',
            'id_gedung',
        );
    }

    public function barang(): HasMany
    {
        return $this->hasMany(
            Barang::class,
            'id_ruangan',
            'id_ruangan',
        );
    }

    public function laporan(): HasMany
    {
        return $this->hasMany(
            Laporan::class,
            'id_ruangan',
            'id_ruangan',
        );
    }
}
