<?php

namespace App\Services;

use App\Models\SukuCadang;
use Illuminate\Support\Facades\DB;
use PDO;

/**
 * Kumpulan kueri agregasi untuk Laporan & Dashboard.
 *
 * ATURAN KEAMANAN: semua nilai dari pengguna (tahun, bulan, ambang biaya,
 * id sopir) dikirim sebagai parameter binding "?" → PDO prepared statement.
 * Tidak ada satu pun nilai input yang digabung ke string SQL.
 * Kueri-kueri ini sama dengan database/sql/07_query_laporan.sql.
 */
class LaporanService
{
    /** L1. Biaya per bulan dalam satu tahun (COUNT, SUM, AVG + GROUP BY) */
    public function biayaPerBulan(int $tahun): array
    {
        return DB::select('
            SELECT MONTH(tanggal)             AS bulan,
                   COUNT(*)                   AS jumlah_servis,
                   SUM(total_biaya)           AS total_biaya,
                   ROUND(AVG(total_biaya), 2) AS rata_rata
              FROM servis
             WHERE YEAR(tanggal) = ?
             GROUP BY MONTH(tanggal)
             ORDER BY bulan
        ', [$tahun]);
    }

    /**
     * L2. Memanggil STORED PROCEDURE sp_laporan_biaya(tahun, bulan).
     * Procedure mengembalikan DUA result set, sehingga dipakai PDO langsung:
     * fetchAll() untuk result set pertama, nextRowset() untuk berikutnya.
     *
     * @return array{per_bengkel: array, per_jenis_kendaraan: array}
     */
    public function spLaporanBiaya(int $tahun, ?int $bulan): array
    {
        $stmt = DB::getPdo()->prepare('CALL sp_laporan_biaya(?, ?)');
        $stmt->bindValue(1, $tahun, PDO::PARAM_INT);
        $stmt->bindValue(2, $bulan, $bulan === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
        $stmt->execute();

        $perBengkel = $stmt->fetchAll(PDO::FETCH_OBJ);
        $stmt->nextRowset();
        $perJenis = $stmt->fetchAll(PDO::FETCH_OBJ);
        $stmt->closeCursor();   // bebaskan koneksi untuk kueri berikutnya

        return ['per_bengkel' => $perBengkel, 'per_jenis_kendaraan' => $perJenis];
    }

    /**
     * L3. Per jenis servis (COUNT, SUM, AVG, MIN, MAX).
     * LEFT JOIN ke subquery (detail + servis pada tahun ?) → jenis servis
     * yang tidak dikerjakan pada tahun tsb tetap muncul dengan nilai 0.
     */
    public function perJenisServis(int $tahun): array
    {
        return DB::select('
            SELECT js.nama                          AS jenis_servis,
                   COUNT(x.servis_id)               AS kali_dikerjakan,
                   COALESCE(SUM(x.biaya_jasa), 0)   AS total_jasa,
                   ROUND(AVG(x.biaya_jasa), 2)      AS rata_rata,
                   MIN(x.biaya_jasa)                AS termurah,
                   MAX(x.biaya_jasa)                AS termahal
              FROM jenis_servis js
              LEFT JOIN (
                    SELECT ds.jenis_servis_id, ds.servis_id, ds.biaya_jasa
                      FROM detail_servis ds
                      JOIN servis s ON s.id = ds.servis_id
                     WHERE YEAR(s.tanggal) = ?
              ) x ON x.jenis_servis_id = js.id
             GROUP BY js.id, js.nama
             ORDER BY kali_dikerjakan DESC, js.nama
        ', [$tahun]);
    }

    /** L4. Kendaraan dengan total biaya servis > X — filter hasil agregasi memakai HAVING */
    public function kendaraanBiayaDiAtas(float $minimal): array
    {
        return DB::select('
            SELECT k.plat_nomor,
                   CONCAT(k.merk, \' \', k.model) AS kendaraan,
                   k.jenis,
                   u.name                       AS sopir,
                   COUNT(s.id)                  AS jumlah_servis,
                   SUM(s.total_biaya)           AS total_biaya,
                   MAX(s.tanggal)               AS servis_terakhir
              FROM kendaraan k
              JOIN servis s     ON s.kendaraan_id = k.id
              LEFT JOIN users u ON u.id = k.sopir_id
             GROUP BY k.id, k.plat_nomor, k.merk, k.model, k.jenis, u.name
            HAVING SUM(s.total_biaya) > ?
             ORDER BY total_biaya DESC
        ', [$minimal]);
    }

    /** L5. Suku cadang paling sering dipakai */
    public function sukuCadangTerlaris(int $limit = 10): array
    {
        return DB::select('
            SELECT sc.kode, sc.nama, sc.satuan, sc.stok,
                   COUNT(d.servis_id) AS dipakai_di_nota,
                   SUM(d.qty)         AS total_qty,
                   SUM(d.subtotal)    AS total_nilai
              FROM detail_suku_cadang d
              JOIN suku_cadang sc ON sc.id = d.suku_cadang_id
             GROUP BY sc.id, sc.kode, sc.nama, sc.satuan, sc.stok
             ORDER BY total_qty DESC, dipakai_di_nota DESC
             LIMIT ?
        ', [$limit]);
    }

    /** L6. Stok menipis (≤ batas) */
    public function stokMenipis(int $batas = SukuCadang::BATAS_STOK_MENIPIS): array
    {
        return DB::select('
            SELECT kode, nama, satuan, harga, stok
              FROM suku_cadang
             WHERE stok <= ?
             ORDER BY stok, nama
        ', [$batas]);
    }

    /** L7. Rekap status pengingat dari VIEW (COUNT + GROUP BY). $sopirId null = semua */
    public function rekapStatus(?int $sopirId = null): array
    {
        $baris = DB::table('v_status_pengingat')
            ->selectRaw('status, COUNT(*) AS jumlah')
            ->when($sopirId, fn ($q) => $q->where('sopir_id', $sopirId))
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        return [
            'Terlambat' => (int) ($baris['Terlambat'] ?? 0),
            'Segera' => (int) ($baris['Segera'] ?? 0),
            'Aman' => (int) ($baris['Aman'] ?? 0),
        ];
    }

    /** L8. Kartu ringkasan dashboard admin (subquery skalar dalam satu SELECT) */
    public function ringkasanAdmin(): object
    {
        return DB::selectOne('
            SELECT (SELECT COUNT(*) FROM kendaraan)                                     AS total_kendaraan,
                   (SELECT COUNT(*) FROM users WHERE role = ? AND aktif = 1)            AS sopir_aktif,
                   (SELECT COUNT(*) FROM servis
                     WHERE YEAR(tanggal) = YEAR(CURDATE()) AND MONTH(tanggal) = MONTH(CURDATE())) AS servis_bulan_ini,
                   (SELECT COALESCE(SUM(total_biaya), 0) FROM servis
                     WHERE YEAR(tanggal) = YEAR(CURDATE()))                             AS biaya_tahun_ini,
                   (SELECT COUNT(*) FROM v_status_pengingat WHERE status = ?)           AS terlambat
        ', ['sopir', 'Terlambat']);
    }

    /** L9. Ringkasan per sopir dari VIEW v_riwayat_servis */
    public function ringkasanSopir(int $sopirId): object
    {
        return DB::selectOne('
            SELECT COUNT(*)                       AS jumlah_servis,
                   COALESCE(SUM(total_biaya), 0)  AS total_biaya,
                   COALESCE(ROUND(AVG(total_biaya), 2), 0) AS rata_rata,
                   MAX(tanggal)                   AS servis_terakhir
              FROM v_riwayat_servis
             WHERE sopir_id = ?
        ', [$sopirId]);
    }

    /** Daftar tahun yang punya transaksi (untuk dropdown filter) */
    public function daftarTahun(): array
    {
        $tahun = DB::table('servis')->selectRaw('DISTINCT YEAR(tanggal) AS t')->orderByDesc('t')->pluck('t')->all();

        return $tahun ?: [(int) date('Y')];
    }
}
