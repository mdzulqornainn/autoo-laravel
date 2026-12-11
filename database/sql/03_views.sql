-- =====================================================================
-- AutoOto — 03_views.sql
-- Dua VIEW yang masing-masing menggabungkan ≥ 3 tabel.
-- =====================================================================

-- ---------------------------------------------------------------------
-- v_riwayat_servis
-- Satu baris = satu nota servis lengkap dengan data kendaraan, sopir,
-- bengkel, pencatat, dan ringkasan jenis pekerjaan.
-- Tabel: servis, kendaraan, bengkel, users (2x: sopir & pencatat),
--        detail_servis, jenis_servis  → 6 tabel.
-- Teknik:
--  * LEFT JOIN users sopir  → kendaraan boleh tanpa sopir (sopir_id NULL)
--  * LEFT JOIN detail_servis → servis tetap tampil walau belum ada detail
--  * GROUP_CONCAT + GROUP BY s.id → banyak jenis servis digabung jadi 1 teks.
--    Kolom tabel lain boleh dipilih tanpa agregasi karena bergantung
--    fungsional pada s.id (MySQL 8 mendeteksinya lewat join ke PK).
-- ---------------------------------------------------------------------
CREATE OR REPLACE VIEW v_riwayat_servis AS
SELECT
    s.id                AS servis_id,
    s.no_servis,
    s.tanggal,
    s.km_servis,
    s.total_biaya,
    s.catatan,
    k.id                AS kendaraan_id,
    k.plat_nomor,
    k.merk,
    k.model,
    k.jenis             AS jenis_kendaraan,
    k.sopir_id,
    sopir.name          AS nama_sopir,
    b.id                AS bengkel_id,
    b.nama              AS nama_bengkel,
    b.kota              AS kota_bengkel,
    s.dicatat_oleh,
    pencatat.name       AS nama_pencatat,
    COUNT(ds.jenis_servis_id)                                   AS jumlah_jasa,
    GROUP_CONCAT(js.nama ORDER BY js.nama SEPARATOR ', ')       AS daftar_jasa
FROM servis s
JOIN kendaraan k          ON k.id = s.kendaraan_id
JOIN bengkel b            ON b.id = s.bengkel_id
JOIN users pencatat       ON pencatat.id = s.dicatat_oleh
LEFT JOIN users sopir     ON sopir.id = k.sopir_id
LEFT JOIN detail_servis ds ON ds.servis_id = s.id
LEFT JOIN jenis_servis js  ON js.id = ds.jenis_servis_id
GROUP BY s.id;

-- ---------------------------------------------------------------------
-- v_status_pengingat
-- Untuk setiap pasangan (kendaraan, jenis servis) ambil servis TERAKHIR,
-- lalu hitung jadwal berikutnya & status.
-- Tabel: servis, detail_servis, jenis_servis, kendaraan, users → 5 tabel.
-- Teknik:
--  * Window function ROW_NUMBER() OVER (PARTITION BY kendaraan, jenis
--    ORDER BY tanggal DESC) → rn = 1 adalah servis terakhir.
--  * tanggal_berikutnya = tanggal + interval_hari  (DATE_ADD)
--  * sisa_hari = selisih hari dari hari ini       (DATEDIFF)
--  * status: Terlambat (<0), Segera (0–7), Aman (>7). Aturan ini SAMA
--    dengan fn_status_servis() di file 04; ditulis ulang sebagai CASE
--    karena view dibuat lebih dulu (03) daripada function (04) dan MySQL
--    menolak view yang merujuk function yang belum ada (error 1305).
-- ---------------------------------------------------------------------
CREATE OR REPLACE VIEW v_status_pengingat AS
SELECT
    t.kendaraan_id,
    k.plat_nomor,
    k.merk,
    k.model,
    k.jenis                                        AS jenis_kendaraan,
    k.sopir_id,
    u.name                                         AS nama_sopir,
    t.jenis_servis_id,
    js.nama                                        AS nama_jenis_servis,
    js.interval_hari,
    t.servis_id                                    AS servis_terakhir_id,
    t.tanggal                                      AS tanggal_terakhir,
    t.km_servis                                    AS km_terakhir_servis,
    DATE_ADD(t.tanggal, INTERVAL js.interval_hari DAY)                     AS tanggal_berikutnya,
    DATEDIFF(DATE_ADD(t.tanggal, INTERVAL js.interval_hari DAY), CURDATE()) AS sisa_hari,
    CASE
        WHEN DATEDIFF(DATE_ADD(t.tanggal, INTERVAL js.interval_hari DAY), CURDATE()) < 0  THEN 'Terlambat'
        WHEN DATEDIFF(DATE_ADD(t.tanggal, INTERVAL js.interval_hari DAY), CURDATE()) <= 7 THEN 'Segera'
        ELSE 'Aman'
    END                                            AS status
FROM (
    SELECT
        s.id AS servis_id,
        s.kendaraan_id,
        s.tanggal,
        s.km_servis,
        ds.jenis_servis_id,
        ROW_NUMBER() OVER (
            PARTITION BY s.kendaraan_id, ds.jenis_servis_id
            ORDER BY s.tanggal DESC, s.id DESC
        ) AS rn
    FROM servis s
    JOIN detail_servis ds ON ds.servis_id = s.id
) t
JOIN kendaraan k     ON k.id = t.kendaraan_id
JOIN jenis_servis js ON js.id = t.jenis_servis_id
LEFT JOIN users u    ON u.id = k.sopir_id
WHERE t.rn = 1;

-- Uji:
-- SELECT * FROM v_riwayat_servis ORDER BY tanggal DESC;
-- SELECT plat_nomor, nama_jenis_servis, tanggal_berikutnya, sisa_hari, status
--   FROM v_status_pengingat ORDER BY sisa_hari;
