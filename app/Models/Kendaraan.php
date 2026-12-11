<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Kendaraan (motor/mobil) yang dipegang maksimal satu sopir. */
class Kendaraan extends Model
{
    protected $table = 'kendaraan';

    // km_terakhir tidak diisi dari form: dijaga oleh trigger trg_servis_after_insert
    protected $fillable = ['plat_nomor', 'merk', 'model', 'jenis', 'tahun', 'sopir_id'];

    protected $casts = [
        'tahun' => 'integer',
        'km_terakhir' => 'integer',
    ];

    /** Kendaraan (0..N) → sopir (0..1). FK sopir_id boleh NULL */
    public function sopir(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sopir_id');
    }

    /** Kendaraan (1) → servis (0..N) */
    public function servis(): HasMany
    {
        return $this->hasMany(Servis::class);
    }

    /** Nama lengkap untuk tampilan, mis. "Toyota Avanza" */
    public function getNamaAttribute(): string
    {
        return "{$this->merk} {$this->model}";
    }

    /**
     * Scope: kendaraan yang boleh diakses pengguna.
     * Admin → semua; sopir → hanya miliknya (sopir_id = id pengguna).
     */
    public function scopeMilik(Builder $query, User $user): Builder
    {
        return $user->isAdmin() ? $query : $query->where('sopir_id', $user->id);
    }
}
