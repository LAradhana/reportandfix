<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'id_laporan',
    'jenis',
    'path_file',
])]

class FotoLaporan extends Model
{
    protected $table = 'foto_laporan';
    protected $primaryKey = 'id_foto';

    public function laporan(): BelongsTo
    {
        return $this->belongsTo(
            Laporan::class,
            'id_laporan',
            'id_laporan',
        );
    }
}
