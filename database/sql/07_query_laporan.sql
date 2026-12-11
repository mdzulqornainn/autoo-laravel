-- =====================================================================
-- AutoOto — 07_query_laporan.sql
-- Kueri agregasi yang dipakai halaman Laporan & Dashboard.
-- Parameter ditulis sebagai variabel @..; di aplikasi Laravel variabel
-- ini diganti placeholder "?" (prepared statement / binding).
-- =====================================================================
USE autooto;

SET @tahun     = YEAR(CURDATE());
SET @min_biaya = 500000;   -- ambang laporan "kendaraan dengan biaya > X"
SET @batas_stok = 5;       -- ambang stok menipis

-- ---------------------------------------------------------------------
-- L1. Biaya servis per bulan (12 bulan terakhir)
--     COUNT, SUM, AVG + GROUP BY tahun-bulan
-- ---------------------------------------------------------------------
SELECT DATE_FORMAT(tanggal, '%Y-%m')   AS periode,
       COUNT(*)                        AS jumlah_servis,
       SUM(total_biaya)                AS total_biaya,
       ROUND(AVG(total_biaya), 2)      AS rata_rata
  FROM servis
 WHERE tanggal >= CURDATE() - INTERVAL 12 MONTH
 GROUP BY DATE_FORMAT(tanggal, '%Y-%m')
 ORDER BY periode;

-- ---------------------------------------------------------------------
-- L2. Biaya per bengkel — hanya bengkel dengan ≥ 2 transaksi (HAVING)
--     COUNT, SUM, AVG, MIN, MAX
-- ---------------------------------------------------------------------
SELECT b.nama                          AS bengkel,
       COUNT(s.id)                     AS jumlah_servis,
       SUM(s.total_biaya)              AS total_biaya,
       ROUND(AVG(s.total_biaya), 2)    AS rata_rata,
       MIN(s.total_biaya)              AS terendah,
       MAX(s.total_biaya)              AS tertinggi
  FROM servis s
  JOIN bengkel b ON b.id = s.bengkel_id
 GROUP BY b.id, b.nama
HAVING COUNT(s.id) >= 2
 ORDER BY total_biaya DESC;

-- ---------------------------------------------------------------------
-- L3. Per jenis servis: berapa kali dikerjakan & pendapatan jasa
--     LEFT JOIN agar jenis yang belum pernah dipakai tetap muncul (0)
-- ---------------------------------------------------------------------
SELECT js.nama                         AS jenis_servis,
       COUNT(ds.servis_id)             AS kali_dikerjakan,
       COALESCE(SUM(ds.biaya_jasa), 0) AS total_jasa,
       ROUND(AVG(ds.biaya_jasa), 2)    AS rata_rata_jasa,
       MIN(ds.biaya_jasa)              AS termurah,
       MAX(ds.biaya_jasa)              AS termahal
  FROM jenis_servis js
  LEFT JOIN detail_servis ds ON ds.jenis_servis_id = js.id
 GROUP BY js.id, js.nama
 ORDER BY kali_dikerjakan DESC, js.nama;

-- ---------------------------------------------------------------------
-- L4. Kendaraan dengan total biaya servis > X  (HAVING SUM > ?)
-- ---------------------------------------------------------------------
SELECT k.plat_nomor,
       CONCAT(k.merk, ' ', k.model)    AS kendaraan,
       u.name                          AS sopir,
       COUNT(s.id)                     AS jumlah_servis,
       SUM(s.total_biaya)              AS total_biaya
  FROM kendaraan k
  JOIN servis s     ON s.kendaraan_id = k.id
  LEFT JOIN users u ON u.id = k.sopir_id
 GROUP BY k.id, k.plat_nomor, k.merk, k.model, u.name
HAVING SUM(s.total_biaya) > @min_biaya
 ORDER BY total_biaya DESC;

-- ---------------------------------------------------------------------
-- L5. Suku cadang paling sering dipakai (top 5)
-- ---------------------------------------------------------------------
SELECT sc.kode, sc.nama,
       COUNT(d.servis_id)              AS dipakai_di_nota,
       SUM(d.qty)                      AS total_qty,
       SUM(d.subtotal)                 AS total_nilai
  FROM detail_suku_cadang d
  JOIN suku_cadang sc ON sc.id = d.suku_cadang_id
 GROUP BY sc.id, sc.kode, sc.nama
 ORDER BY total_qty DESC
 LIMIT 5;

-- ---------------------------------------------------------------------
-- L6. Stok menipis (≤ batas)
-- ---------------------------------------------------------------------
SELECT kode, nama, satuan, stok
  FROM suku_cadang
 WHERE stok <= @batas_stok
 ORDER BY stok, nama;

-- ---------------------------------------------------------------------
-- L7. Rekap status pengingat dari VIEW (COUNT + GROUP BY)
-- ---------------------------------------------------------------------
SELECT status, COUNT(*) AS jumlah
  FROM v_status_pengingat
 GROUP BY status
 ORDER BY FIELD(status, 'Terlambat', 'Segera', 'Aman');

-- ---------------------------------------------------------------------
-- L8. Kartu ringkasan dashboard admin (subquery skalar)
-- ---------------------------------------------------------------------
SELECT (SELECT COUNT(*) FROM kendaraan)                                    AS total_kendaraan,
       (SELECT COUNT(*) FROM users WHERE role = 'sopir' AND aktif = 1)     AS sopir_aktif,
       (SELECT COUNT(*) FROM servis
         WHERE YEAR(tanggal) = YEAR(CURDATE()) AND MONTH(tanggal) = MONTH(CURDATE())) AS servis_bulan_ini,
       (SELECT COALESCE(SUM(total_biaya), 0) FROM servis WHERE YEAR(tanggal) = @tahun) AS biaya_tahun_ini,
       (SELECT COUNT(*) FROM v_status_pengingat WHERE status = 'Terlambat') AS pengingat_terlambat;

-- ---------------------------------------------------------------------
-- L9. Ringkasan per sopir (dashboard sopir) — contoh sopir id 2 (Budi)
-- ---------------------------------------------------------------------
SET @sopir = 2;
SELECT COUNT(*) AS jumlah_servis, COALESCE(SUM(total_biaya), 0) AS total_biaya,
       MAX(tanggal) AS servis_terakhir
  FROM v_riwayat_servis
 WHERE sopir_id = @sopir;

-- ---------------------------------------------------------------------
-- L10. Memanggil Stored Procedure laporan & Function
-- ---------------------------------------------------------------------
CALL sp_laporan_biaya(@tahun, NULL);           -- setahun
CALL sp_laporan_biaya(@tahun, MONTH(CURDATE())); -- bulan ini

-- Bukti fn_status_servis konsisten dengan kolom status di view (harus 0 baris)
SELECT plat_nomor, nama_jenis_servis, status, fn_status_servis(tanggal_berikutnya) AS status_fn
  FROM v_status_pengingat
 WHERE status <> fn_status_servis(tanggal_berikutnya);
