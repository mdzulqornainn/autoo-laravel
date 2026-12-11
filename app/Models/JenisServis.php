<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/** Katalog jenis pekerjaan servis. */
class JenisServis extends Model
{
    protected $table = 'jenis_servis';

    public $timestamps = false;   // tabel ini tidak punya created_at/updated_at

    protected $fillable = ['nama', 'interval_hari', 'biaya_jasa_standar'];

    protected $casts = [
        'interval_hari' => 'integer',
        'biaya_jasa_standar' => 'decimal:2',
    ];

    /** M:N ke servis lewat tabel asosiatif detail_servis */
    public function servis(): BelongsToMany
    {
        return $this->belongsToMany(Servis::class, 'detail_servis', 'jenis_servis_id', 'servis_id')
            ->withPivot('biaya_jasa');
    }
}
