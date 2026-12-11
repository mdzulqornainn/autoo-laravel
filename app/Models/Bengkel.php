<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Master bengkel. */
class Bengkel extends Model
{
    protected $table = 'bengkel';

    protected $fillable = ['nama', 'alamat', 'no_telp', 'kota'];

    /** Bengkel (1) → servis (0..N) */
    public function servis(): HasMany
    {
        return $this->hasMany(Servis::class);
    }
}
