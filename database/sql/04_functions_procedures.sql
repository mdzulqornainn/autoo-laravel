-- =====================================================================
-- AutoOto — 04_functions_procedures.sql
-- Stored Function & Stored Procedure.
--
-- Catatan: binary log MySQL aktif, sehingga setiap function WAJIB
-- mendeklarasikan sifatnya (NO SQL / READS SQL DATA / DETERMINISTIC),
-- jika tidak MySQL menolak dengan error 1418.
-- Blok DELIMITER $$ diperlukan untuk mysql CLI; migration Laravel
-- memecah file ini per "$$" sebelum dieksekusi.
-- =====================================================================

DELIMITER $$

-- ---------------------------------------------------------------------
-- fn_status_servis(tgl_berikutnya) → 'Terlambat' | 'Segera' | 'Aman'
-- NOT DETERMINISTIC karena hasilnya bergantung pada CURDATE().
-- ---------------------------------------------------------------------
DROP FUNCTION IF EXISTS fn_status_servis $$
CREATE FUNCTION fn_status_servis(p_tgl_berikutnya DATE)
RETURNS VARCHAR(10)
NOT DETERMINISTIC
NO SQL
COMMENT 'Status pengingat: Terlambat (<0 hari), Segera (0-7 hari), Aman (>7 hari)'
BEGIN
    DECLARE v_sisa INT;
    SET v_sisa = DATEDIFF(p_tgl_berikutnya, CURDATE());

    IF v_sisa < 0 THEN
        RETURN 'Terlambat';
    ELSEIF v_sisa <= 7 THEN
        RETURN 'Segera';
    END IF;
    RETURN 'Aman';
END $$

-- ---------------------------------------------------------------------
-- fn_no_servis_berikutnya(tanggal) → 'SRV-YYYYMM-NNNN'
-- Nomor urut = nomor terbesar pada bulan yang sama + 1.
-- Dipakai oleh aplikasi & sp_catat_servis.
-- ---------------------------------------------------------------------
DROP FUNCTION IF EXISTS fn_no_servis_berikutnya $$
CREATE FUNCTION fn_no_servis_berikutnya(p_tanggal DATE)
RETURNS VARCHAR(20)
NOT DETERMINISTIC
READS SQL DATA
BEGIN
    DECLARE v_prefix VARCHAR(12);
    DECLARE v_urut   INT;

    SET v_prefix = CONCAT('SRV-', DATE_FORMAT(p_tanggal, '%Y%m'), '-');

    -- Ambil 4 digit terakhir sebagai angka, cari yang terbesar
    SELECT COALESCE(MAX(CAST(SUBSTRING_INDEX(no_servis, '-', -1) AS UNSIGNED)), 0) + 1
      INTO v_urut
      FROM servis
     WHERE no_servis LIKE CONCAT(v_prefix, '%');

    RETURN CONCAT(v_prefix, LPAD(v_urut, 4, '0'));
END $$

-- ---------------------------------------------------------------------
-- sp_hitung_total_servis(servis_id)
-- Prosedur bantu: total_biaya = Σ biaya_jasa + Σ subtotal suku cadang.
-- Dipanggil oleh trigger detail (file 05).
-- ---------------------------------------------------------------------
DROP PROCEDURE IF EXISTS sp_hitung_total_servis $$
CREATE PROCEDURE sp_hitung_total_servis(IN p_servis_id BIGINT UNSIGNED)
BEGIN
    UPDATE servis s
       SET s.total_biaya =
             (SELECT COALESCE(SUM(ds.biaya_jasa), 0)
                FROM detail_servis ds WHERE ds.servis_id = p_servis_id)
           + (SELECT COALESCE(SUM(dsc.subtotal), 0)
                FROM detail_suku_cadang dsc WHERE dsc.servis_id = p_servis_id)
     WHERE s.id = p_servis_id;
END $$

-- ---------------------------------------------------------------------
-- sp_laporan_biaya(tahun, bulan)
-- Laporan agregasi biaya servis pada periode tertentu.
-- p_bulan = NULL → seluruh bulan pada tahun tsb.
-- Menghasilkan DUA result set:
--   1) per bengkel         : COUNT, SUM, AVG, MIN, MAX + HAVING
--   2) per jenis kendaraan : COUNT, SUM, AVG + HAVING
-- ---------------------------------------------------------------------
DROP PROCEDURE IF EXISTS sp_laporan_biaya $$
CREATE PROCEDURE sp_laporan_biaya(IN p_tahun SMALLINT, IN p_bulan TINYINT)
BEGIN
    -- Validasi parameter: SIGNAL jika bulan di luar 1..12
    IF p_bulan IS NOT NULL AND (p_bulan < 1 OR p_bulan > 12) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Bulan harus antara 1 dan 12';
    END IF;

    -- Result set 1: per bengkel
    SELECT  b.id                      AS bengkel_id,
            b.nama                    AS nama_bengkel,
            COUNT(s.id)               AS jumlah_servis,
            SUM(s.total_biaya)        AS total_biaya,
            ROUND(AVG(s.total_biaya), 2) AS rata_rata_biaya,
            MIN(s.total_biaya)        AS biaya_terendah,
            MAX(s.total_biaya)        AS biaya_tertinggi
      FROM servis s
      JOIN bengkel b ON b.id = s.bengkel_id
     WHERE YEAR(s.tanggal) = p_tahun
       AND (p_bulan IS NULL OR MONTH(s.tanggal) = p_bulan)
     GROUP BY b.id, b.nama
    HAVING SUM(s.total_biaya) > 0          -- hanya bengkel yang ada transaksinya bernilai
     ORDER BY total_biaya DESC;

    -- Result set 2: per jenis kendaraan
    SELECT  k.jenis                   AS jenis_kendaraan,
            COUNT(s.id)               AS jumlah_servis,
            COUNT(DISTINCT k.id)      AS jumlah_kendaraan,
            SUM(s.total_biaya)        AS total_biaya,
            ROUND(AVG(s.total_biaya), 2) AS rata_rata_biaya
      FROM servis s
      JOIN kendaraan k ON k.id = s.kendaraan_id
     WHERE YEAR(s.tanggal) = p_tahun
       AND (p_bulan IS NULL OR MONTH(s.tanggal) = p_bulan)
     GROUP BY k.jenis
    HAVING COUNT(s.id) >= 1
     ORDER BY total_biaya DESC;
END $$

-- ---------------------------------------------------------------------
-- sp_catat_servis(...)
-- Contoh TRANSAKSI di dalam stored procedure: mencatat 1 servis dengan
-- 1 jasa dan (opsional) 1 suku cadang secara atomik.
-- EXIT HANDLER FOR SQLEXCEPTION → ROLLBACK lalu RESIGNAL (error
-- diteruskan ke pemanggil). Contoh pemakaian di 06_demo_transaction.sql.
-- (Aplikasi Laravel memakai DB::transaction() dengan logika yang sama
--  tetapi mendukung banyak jasa & suku cadang.)
-- ---------------------------------------------------------------------
DROP PROCEDURE IF EXISTS sp_catat_servis $$
CREATE PROCEDURE sp_catat_servis(
    IN  p_kendaraan_id    BIGINT UNSIGNED,
    IN  p_bengkel_id      BIGINT UNSIGNED,
    IN  p_user_id         BIGINT UNSIGNED,
    IN  p_tanggal         DATE,
    IN  p_km              INT UNSIGNED,
    IN  p_jenis_servis_id BIGINT UNSIGNED,
    IN  p_biaya_jasa      DECIMAL(12,2),
    IN  p_suku_cadang_id  BIGINT UNSIGNED,   -- boleh NULL
    IN  p_qty             INT,
    OUT p_servis_id       BIGINT UNSIGNED
)
BEGIN
    DECLARE v_harga DECIMAL(12,2);

    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;        -- batalkan header + detail yang sempat tersimpan
        SET p_servis_id = NULL;
        RESIGNAL;        -- teruskan pesan error asli (mis. stok tidak cukup)
    END;

    START TRANSACTION;

    INSERT INTO servis (no_servis, kendaraan_id, bengkel_id, dicatat_oleh, tanggal, km_servis, created_at, updated_at)
    VALUES (fn_no_servis_berikutnya(p_tanggal), p_kendaraan_id, p_bengkel_id, p_user_id, p_tanggal, p_km, NOW(), NOW());
    SET p_servis_id = LAST_INSERT_ID();

    INSERT INTO detail_servis (servis_id, jenis_servis_id, biaya_jasa)
    VALUES (p_servis_id, p_jenis_servis_id, p_biaya_jasa);

    IF p_suku_cadang_id IS NOT NULL THEN
        -- harga_satuan disalin dari harga master saat ini.
        -- Harga dibaca ke variabel dulu (bukan INSERT ... SELECT FROM
        -- suku_cadang) karena trigger detail meng-UPDATE suku_cadang;
        -- MySQL melarang trigger mengubah tabel yang sedang dibaca oleh
        -- statement pemicunya (error 1442).
        SELECT harga INTO v_harga FROM suku_cadang WHERE id = p_suku_cadang_id;

        INSERT INTO detail_suku_cadang (servis_id, suku_cadang_id, qty, harga_satuan)
        VALUES (p_servis_id, p_suku_cadang_id, p_qty, COALESCE(v_harga, 0));
    END IF;

    COMMIT;
END $$

DELIMITER ;

-- Uji:
-- SELECT fn_status_servis(CURDATE() - INTERVAL 1 DAY), fn_status_servis(CURDATE() + INTERVAL 3 DAY), fn_status_servis(CURDATE() + INTERVAL 30 DAY);
-- SELECT fn_no_servis_berikutnya(CURDATE());
-- CALL sp_laporan_biaya(YEAR(CURDATE()), NULL);
