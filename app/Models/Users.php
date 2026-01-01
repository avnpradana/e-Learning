<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Users extends Authenticatable
{
    use HasApiTokens, Notifiable;

    /**
     * Mass assignable
     */
    protected $guarded = [];

    /**
     * Hidden attributes
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casts
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Relasi: User bisa mengikuti banyak kelas
     */
    public function kelas(): BelongsToMany
    {
        return $this->belongsToMany(
            Kelas::class,
            'kelas_siswa', // tabel pivot
            'user_id',     // FK user di pivot
            'kelas_id'     // FK kelas di pivot
        )->withTimestamps();
    }
}
