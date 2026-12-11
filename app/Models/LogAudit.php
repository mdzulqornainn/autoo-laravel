<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Log audit — hanya dibaca dari aplikasi. Baris ditulis oleh trigger
 * database (trg_servis_after_insert/update/delete), bukan oleh PHP.
 */
class LogAudit extends Model
{
    protected $table = 'log_audit';

    public $timestamps = false;

    protected $guarded = ['*'];   // tidak ada kolom yang boleh diisi dari aplikasi

    protected $casts = [
        'data_lama' => 'array',
        'data_baru' => 'array',
        'waktu' => 'datetime',
    ];
}
