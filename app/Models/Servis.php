<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Header transaksi servis.
 * total_biaya TIDAK ada di $fillable: nilainya dihitung trigger database
 * dari detail_servis + detail_suku_cadang.
 */
class Servis extends Model
{
    protected $table = 'servis';

    protected $fillable = [
        'no_servis', 'kendaraan_id', 'bengkel_id', 'dicatat_oleh',
        'tanggal', 'km_servis', 'catatan',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'km_servis' => 'integer',
        'total_biaya' => 'decimal:2',
    ];

    public function kendaraan(): BelongsTo
    {
        return $this->belongsTo(Kendaraan::class);
    }

    public function bengkel(): BelongsTo
    {
        return $this->belongsTo(Bengkel::class);
    }

    public function pencatat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dicatat_oleh');
    }

    /** M:N servis ↔ jenis_servis (tabel asosiatif detail_servis) */
    public function jenisServis(): BelongsToMany
    {
        return $this->belongsToMany(JenisServis::class, 'detail_servis', 'servis_id', 'jenis_servis_id')
            ->withPivot('biaya_jasa');
    }

    /** M:N servis ↔ suku_cadang (tabel asosiatif detail_suku_cadang) */
    public function sukuCadang(): BelongsToMany
    {
        return $this->belongsToMany(SukuCadang::class, 'detail_suku_cadang', 'servis_id', 'suku_cadang_id')
            ->withPivot('qty', 'harga_satuan', 'subtotal');
    }

    /**
     * Scope: servis yang boleh dilihat pengguna.
     * Sopir hanya servis untuk kendaraan yang dipegangnya (subquery whereHas).
     */
    public function scopeMilik(Builder $query, User $user): Builder
    {
        if ($user->isAdmin()) {
            return $query;
        }

        return $query->whereHas('kendaraan', fn (Builder $q) => $q->where('sopir_id', $user->id));
    }
}
