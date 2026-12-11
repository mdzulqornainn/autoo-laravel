<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Pengguna sistem: role 'admin' atau 'sopir'.
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_SOPIR = 'sopir';

    /**
     * Mass assignment: hanya kolom ini yang boleh diisi dari form.
     * 'role' sengaja TIDAK dimasukkan agar pengguna tidak bisa menaikkan
     * hak aksesnya sendiri lewat request palsu; role di-set eksplisit.
     */
    protected $fillable = ['name', 'email', 'password', 'no_hp', 'aktif'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'aktif' => 'boolean',
    ];

    // ---------------------------------------------------------------- relasi

    /** Sopir (1) → kendaraan yang dipegang (0..N). FK kendaraan.sopir_id */
    public function kendaraan(): HasMany
    {
        return $this->hasMany(Kendaraan::class, 'sopir_id');
    }

    /** Pengguna (1) → servis yang dicatatnya (0..N). FK servis.dicatat_oleh */
    public function servisDicatat(): HasMany
    {
        return $this->hasMany(Servis::class, 'dicatat_oleh');
    }

    // ---------------------------------------------------------------- helper

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isSopir(): bool
    {
        return $this->role === self::ROLE_SOPIR;
    }

    /** Scope: hanya akun sopir → User::sopir()->get() */
    public function scopeSopir(Builder $query): Builder
    {
        return $query->where('role', self::ROLE_SOPIR);
    }
}
