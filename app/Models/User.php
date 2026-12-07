<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'nama_user',
    'email',
    'password',
    'role',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;
    protected $table = 'users';
    protected $primaryKey = 'id_user';

    public function laporan(): HasMany
    {
        return $this->hasMany(
            Laporan::class, 
            'id_user', 
            'id_user',
            );
    }

    // laporan yang ditugaskan ke teknisi ini
    public function tugas(): HasMany
    {
        return $this->hasMany(
            Laporan::class,
            'id_teknisi',
            'id_user',
        );
    }

    // tugas aktif (Ditugaskan/Diproses) yang memakai slot; maksimal 3 per teknisi (BR-04)
    public function tugasAktif(): HasMany
    {
        return $this->tugas()->whereIn('id_status', [2, 3]);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
