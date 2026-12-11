<?php

namespace App\Support;

use Illuminate\Database\QueryException;

/**
 * Menerjemahkan error MySQL (QueryException) menjadi pesan ramah
 * Bahasa Indonesia. Dipakai oleh Exception Handler global dan controller,
 * sehingga pelanggaran constraint TIDAK membuat aplikasi crash.
 *
 * Kode error MySQL yang ditangani (errorInfo[1]):
 *   1062 → duplikat UNIQUE / PRIMARY KEY
 *   1451 → hapus/ubah baris induk yang masih dirujuk FK (ON DELETE RESTRICT)
 *   1452 → FK anak merujuk baris induk yang tidak ada
 *   3819 → CHECK constraint dilanggar
 *   1644 → SIGNAL SQLSTATE '45000' dari trigger/procedure (pesan buatan kita)
 */
class PesanErrorDatabase
{
    /** Nama constraint → [field form, pesan ramah] */
    private const UNIQUE = [
        'uq_users_email' => ['email', 'Email ini sudah dipakai akun lain.'],
        'uq_kendaraan_plat' => ['plat_nomor', 'Plat nomor ini sudah terdaftar.'],
        'uq_bengkel_no_telp' => ['no_telp', 'Nomor telepon ini sudah dipakai bengkel lain.'],
        'uq_jenis_servis_nama' => ['nama', 'Nama jenis servis ini sudah ada.'],
        'uq_suku_cadang_kode' => ['kode', 'Kode suku cadang ini sudah dipakai.'],
        'uq_servis_no' => ['no_servis', 'Nomor servis bentrok, silakan simpan ulang.'],
        'PRIMARY' => [null, 'Item yang sama dimasukkan lebih dari sekali pada satu nota.'],
    ];

    private const FK_HAPUS = [
        'fk_servis_kendaraan' => 'Kendaraan ini sudah memiliki riwayat servis sehingga tidak bisa dihapus.',
        'fk_servis_bengkel' => 'Bengkel ini sudah dipakai di transaksi servis sehingga tidak bisa dihapus.',
        'fk_servis_pencatat' => 'Akun ini sudah pernah mencatat servis sehingga tidak bisa dihapus. Nonaktifkan saja akunnya.',
        'fk_ds_jenis' => 'Jenis servis ini sudah dipakai di transaksi servis sehingga tidak bisa dihapus.',
        'fk_dsc_suku_cadang' => 'Suku cadang ini sudah dipakai di transaksi servis sehingga tidak bisa dihapus.',
    ];

    private const CHECK = [
        'ck_kendaraan_tahun' => ['tahun', 'Tahun kendaraan harus antara 1990 dan 2100.'],
        'ck_jenis_servis_interval' => ['interval_hari', 'Interval hari harus lebih dari 0.'],
        'ck_jenis_servis_biaya' => ['biaya_jasa_standar', 'Biaya jasa tidak boleh negatif.'],
        'ck_suku_cadang_harga' => ['harga', 'Harga tidak boleh negatif.'],
        'ck_suku_cadang_stok' => ['stok', 'Stok tidak boleh negatif.'],
        'ck_servis_total' => [null, 'Total biaya tidak boleh negatif.'],
        'ck_detail_servis_biaya' => [null, 'Biaya jasa tidak boleh negatif.'],
        'ck_dsc_qty' => [null, 'Jumlah suku cadang harus lebih dari 0.'],
        'ck_dsc_harga' => [null, 'Harga suku cadang tidak boleh negatif.'],
    ];

    /**
     * @return array{0: ?string, 1: string}  [field atau null, pesan]
     */
    public static function terjemahkan(QueryException $e): array
    {
        $kode = (int) ($e->errorInfo[1] ?? 0);
        $pesanAsli = $e->errorInfo[2] ?? $e->getMessage();

        switch ($kode) {
            case 1062:
                // Contoh: Duplicate entry 'BE 1234 AB' for key 'kendaraan.uq_kendaraan_plat'
                $nama = self::ambil('/for key \'(?:[^.\']+\.)?([^\']+)\'/', $pesanAsli);
                return self::UNIQUE[$nama] ?? [null, 'Data yang sama sudah ada di database.'];

            case 1451:
                // Contoh: ... CONSTRAINT `fk_servis_bengkel` FOREIGN KEY ...
                $nama = self::ambil('/CONSTRAINT `([^`]+)`/', $pesanAsli);
                return [null, self::FK_HAPUS[$nama] ?? 'Data ini masih dipakai oleh data lain sehingga tidak bisa dihapus.'];

            case 1452:
                return [null, 'Data rujukan (kendaraan/bengkel/jenis servis/suku cadang) tidak ditemukan. Muat ulang halaman lalu coba lagi.'];

            case 3819:
                // Contoh: Check constraint 'ck_kendaraan_tahun' is violated.
                $nama = self::ambil('/constraint \'([^\']+)\'/i', $pesanAsli);
                return self::CHECK[$nama] ?? [null, 'Data melanggar aturan validasi database.'];

            case 1644:
                // SIGNAL dari trigger: pesannya kita tulis sendiri di 05_triggers.sql,
                // jadi aman ditampilkan apa adanya.
                return [null, $pesanAsli];
        }

        return [null, 'Terjadi kesalahan pada database. Perubahan dibatalkan.'];
    }

    private static function ambil(string $pola, string $teks): ?string
    {
        return preg_match($pola, $teks, $m) ? $m[1] : null;
    }
}
