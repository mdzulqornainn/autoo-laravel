<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/** Master suku cadang + stok. Stok diubah oleh trigger, bukan oleh form transaksi. */
class SukuCadang extends Model
{
    protected $table = 'suku_cadang';

    public $timestamps = false;

    /** Batas stok dianggap "menipis" (laporan & badge) */
    public const BATAS_STOK_MENIPIS = 5;

    protected $fillable = ['kode', 'nama', 'satuan', 'harga', 'stok'];

    protected $casts = [
        'harga' => 'decimal:2',
        'stok' => 'integer',
    ];

    /** M:N ke servis lewat tabel asosiatif detail_suku_cadang */
    public function servis(): BelongsToMany
    {
        return $this->belongsToMany(Servis::class, 'detail_suku_cadang', 'suku_cadang_id', 'servis_id')
            ->withPivot('qty', 'harga_satuan', 'subtotal');
    }
}
