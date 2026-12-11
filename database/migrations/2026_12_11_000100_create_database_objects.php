<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Membuat objek database lanjutan dari file SQL yang sama dengan
 * lampiran laporan: 03 (view), 04 (function & procedure), 05 (trigger).
 *
 * File SQL memakai "DELIMITER $$" agar bisa dijalankan di mysql CLI.
 * DELIMITER adalah perintah klien CLI, bukan SQL, sehingga di sini
 * baris DELIMITER dibuang dan isi file dipecah per "$$" lalu tiap
 * potongan dieksekusi dengan DB::unprepared() (aman: isi file statis).
 */
return new class extends Migration
{
    private array $files = [
        '03_views.sql',
        '04_functions_procedures.sql',
        '05_triggers.sql',
    ];

    public function up(): void
    {
        foreach ($this->files as $file) {
            self::jalankanFileSql(database_path('sql/' . $file));
        }
    }

    public function down(): void
    {
        $triggers = ['trg_dsc_before_insert', 'trg_dsc_after_insert', 'trg_dsc_after_delete',
            'trg_ds_after_insert', 'trg_ds_after_delete', 'trg_servis_after_insert',
            'trg_servis_after_update', 'trg_servis_before_delete', 'trg_servis_after_delete'];
        foreach ($triggers as $t) {
            DB::unprepared("DROP TRIGGER IF EXISTS {$t}");
        }
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_catat_servis');
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_laporan_biaya');
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_hitung_total_servis');
        DB::unprepared('DROP FUNCTION IF EXISTS fn_no_servis_berikutnya');
        DB::unprepared('DROP FUNCTION IF EXISTS fn_status_servis');
        DB::unprepared('DROP VIEW IF EXISTS v_status_pengingat');
        DB::unprepared('DROP VIEW IF EXISTS v_riwayat_servis');
    }

    /** Buang komentar baris & DELIMITER, pecah per "$$", eksekusi tiap blok. */
    public static function jalankanFileSql(string $path): void
    {
        $sql = file_get_contents($path);
        // Komentar satu baris dibuang dulu (bisa saja memuat teks "$$")
        $sql = preg_replace('/^\s*--.*$/m', '', $sql);
        $sql = preg_replace('/^\s*DELIMITER\s+\S+\s*$/mi', '', $sql);

        foreach (explode('$$', $sql) as $blok) {
            if (trim($blok) !== '') {
                DB::unprepared($blok);
            }
        }
    }
};
