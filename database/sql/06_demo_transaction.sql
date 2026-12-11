-- =====================================================================
-- AutoOto — 06_demo_transaction.sql
-- Demo TRANSACTION (ACID) secara manual di mysql CLI / HeidiSQL.
-- Jalankan per blok agar hasil SELECT di tiap langkah bisa di-screenshot.
--
--   Demo A : START TRANSACTION … COMMIT    (data tersimpan permanen)
--   Demo B : START TRANSACTION … ROLLBACK  (dibatalkan manual)
--   Demo C : CALL sp_catat_servis dengan stok habis → trigger SIGNAL
--            → EXIT HANDLER melakukan ROLLBACK otomatis
-- =====================================================================
USE autooto;

-- ---------------------------------------------------------------------
-- Kondisi awal (screenshot 1)
-- ---------------------------------------------------------------------
SELECT COUNT(*) AS jumlah_servis FROM servis;
SELECT id, kode, nama, stok FROM suku_cadang WHERE id IN (1, 5, 17);  -- OLI-001, FLT-001, VBT-001

-- =====================================================================
-- DEMO A — COMMIT
-- Catat servis Avanza (kendaraan 1) di Maju Motor: Ganti Oli + 4 liter
-- oli + 1 filter. Header & detail berada dalam SATU transaksi.
-- =====================================================================
START TRANSACTION;

SET @no = fn_no_servis_berikutnya(CURDATE());
INSERT INTO servis (no_servis, kendaraan_id, bengkel_id, dicatat_oleh, tanggal, km_servis, catatan, created_at, updated_at)
VALUES (@no, 1, 1, 1, CURDATE(), 48500, 'Demo A - COMMIT', NOW(), NOW());
SET @servis_a = LAST_INSERT_ID();

INSERT INTO detail_servis (servis_id, jenis_servis_id, biaya_jasa) VALUES (@servis_a, 1, 50000);
INSERT INTO detail_suku_cadang (servis_id, suku_cadang_id, qty, harga_satuan) VALUES
    (@servis_a, 1, 4, 85000),
    (@servis_a, 5, 1, 45000);

-- Di dalam transaksi: stok sudah berkurang & total terhitung (oleh trigger)
SELECT no_servis, total_biaya FROM servis WHERE id = @servis_a;     -- 435000
SELECT id, kode, stok FROM suku_cadang WHERE id IN (1, 5);          -- 36, 19

COMMIT;   -- simpan permanen

-- Setelah COMMIT: data tetap ada + tercatat di log audit (screenshot 2)
SELECT * FROM v_riwayat_servis WHERE servis_id = @servis_a;
SELECT id, aksi, id_data, data_baru, waktu FROM log_audit WHERE id_data = @servis_a;

-- =====================================================================
-- DEMO B — ROLLBACK manual
-- Sama seperti demo A, tetapi dibatalkan dengan ROLLBACK.
-- =====================================================================
START TRANSACTION;

SET @no = fn_no_servis_berikutnya(CURDATE());
INSERT INTO servis (no_servis, kendaraan_id, bengkel_id, dicatat_oleh, tanggal, km_servis, catatan, created_at, updated_at)
VALUES (@no, 5, 11, 1, CURDATE(), 16000, 'Demo B - ROLLBACK', NOW(), NOW());
SET @servis_b = LAST_INSERT_ID();
INSERT INTO detail_servis (servis_id, jenis_servis_id, biaya_jasa) VALUES (@servis_b, 1, 60000);
INSERT INTO detail_suku_cadang (servis_id, suku_cadang_id, qty, harga_satuan) VALUES (@servis_b, 1, 4, 85000);

SELECT id, no_servis, total_biaya FROM servis WHERE id = @servis_b;  -- terlihat (belum permanen)
SELECT stok FROM suku_cadang WHERE id = 1;                          -- 32

ROLLBACK; -- batalkan semua perubahan sejak START TRANSACTION

-- Setelah ROLLBACK (screenshot 3): servis hilang, stok kembali, log audit tidak ada
SELECT COUNT(*) AS ada FROM servis WHERE id = @servis_b;              -- 0
SELECT stok FROM suku_cadang WHERE id = 1;                          -- 36
SELECT COUNT(*) AS log_b FROM log_audit WHERE id_data = @servis_b;   -- 0

-- =====================================================================
-- DEMO C — ROLLBACK otomatis karena trigger stok (SIGNAL 45000)
-- VBT-001 (id 17) stoknya 0. sp_catat_servis membuka transaksi, insert
-- header + detail jasa berhasil, insert suku cadang DITOLAK trigger
-- trg_dsc_before_insert → EXIT HANDLER → ROLLBACK → error diteruskan.
-- =====================================================================
SELECT COUNT(*) INTO @jumlah_sebelum FROM servis;

CALL sp_catat_servis(6, 8, 1, CURDATE(), 13000, 11, 60000, 17, 1, @id_baru);
-- ERROR 1644 (45000): Stok suku cadang tidak mencukupi: V-Belt CVT (sisa 0, diminta 1)

-- Bukti atomik (screenshot 4): jumlah servis tidak berubah, @id_baru NULL
SELECT @jumlah_sebelum AS sebelum, (SELECT COUNT(*) FROM servis) AS sesudah, @id_baru AS id_baru;

-- Pembanding: CALL yang sukses (stok cukup) → tersimpan
CALL sp_catat_servis(6, 8, 1, CURDATE(), 13000, 11, 60000, 9, 1, @id_baru);
SELECT @id_baru AS id_baru, no_servis, total_biaya FROM servis WHERE id = @id_baru;

-- =====================================================================
-- (Opsional) Bersihkan data demo: hapus servis demo → trigger
-- trg_servis_before_delete mengembalikan stok, detail terhapus CASCADE,
-- trg_servis_after_delete menulis log DELETE.
-- =====================================================================
-- DELETE FROM servis WHERE id IN (@servis_a, @id_baru);
-- SELECT id, kode, stok FROM suku_cadang WHERE id IN (1, 5, 9);
-- SELECT aksi, id_data, data_lama FROM log_audit ORDER BY id DESC LIMIT 2;
