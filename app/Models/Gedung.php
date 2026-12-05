<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'kode_gedung',
    'nama_gedung',
])]

class Gedung extends Model
{
    protected $table = 'gedung';
    protected $primaryKey = 'id_gedung';

    public function ruangan(): HasMany
    {
        return $this->hasMany(
            Ruangan::class,
            'id_gedung',
            'id_gedung',
        );
    }
}
