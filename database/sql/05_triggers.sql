-- =====================================================================
-- AutoOto — 05_triggers.sql
--
-- Daftar trigger:
--   detail_suku_cadang : trg_dsc_before_insert  (cek stok → SIGNAL 45000)
--                        trg_dsc_after_insert   (kurangi stok, hitung total)
--                        trg_dsc_after_delete   (kembalikan stok, hitung total)
--   detail_servis      : trg_ds_after_insert / trg_ds_after_delete (hitung total)
--   servis             : trg_servis_after_insert  (km kendaraan + audit INSERT)
--                        trg_servis_after_update  (km kendaraan + audit UPDATE)
--                        trg_servis_before_delete (kembalikan stok suku cadang)
--                        trg_servis_after_delete  (audit DELETE)
--
-- Variabel sesi @autooto_seed: bila = 1 (hanya saat 02_seed.sql berjalan)
-- trigger tidak mengubah stok / km / audit, karena seed sudah berisi
-- nilai akhir. Dalam operasi normal variabel ini NULL.
--
-- Mengapa trg_servis_before_delete?
--   MySQL TIDAK menjalankan trigger pada baris anak yang terhapus lewat
--   ON DELETE CASCADE. Jadi saat servis dihapus, stok dikembalikan di sini
--   (sebelum baris detail terhapus otomatis oleh cascade).
--   Trigger detail juga tidak boleh meng-UPDATE tabel servis yang sedang
--   dihapus (error 1442), sehingga pendekatan ini sekaligus menghindarinya.
-- =====================================================================

DELIMITER $$

-- ---------------------------------------------------------------------
-- BEFORE INSERT detail_suku_cadang: tolak bila stok tidak cukup.
-- SELECT ... FOR UPDATE mengunci baris stok sampai transaksi selesai
-- sehingga dua transaksi bersamaan tidak bisa memakai stok yang sama.
-- ---------------------------------------------------------------------
DROP TRIGGER IF EXISTS trg_dsc_before_insert $$
CREATE TRIGGER trg_dsc_before_insert
BEFORE INSERT ON detail_suku_cadang
FOR EACH ROW
BEGIN
    DECLARE v_stok INT;
    DECLARE v_nama VARCHAR(100);
    DECLARE v_pesan VARCHAR(255);

    IF @autooto_seed IS NULL THEN
        SELECT stok, nama INTO v_stok, v_nama
          FROM suku_cadang
         WHERE id = NEW.suku_cadang_id
           FOR UPDATE;

        IF v_stok IS NULL OR v_stok < NEW.qty THEN
            SET v_pesan = CONCAT('Stok suku cadang tidak mencukupi: ', COALESCE(v_nama, '?'),
                                 ' (sisa ', COALESCE(v_stok, 0), ', diminta ', NEW.qty, ')');
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = v_pesan;
        END IF;
    END IF;
END $$

-- AFTER INSERT detail_suku_cadang: kurangi stok & hitung ulang total
DROP TRIGGER IF EXISTS trg_dsc_after_insert $$
CREATE TRIGGER trg_dsc_after_insert
AFTER INSERT ON detail_suku_cadang
FOR EACH ROW
BEGIN
    IF @autooto_seed IS NULL THEN
        UPDATE suku_cadang SET stok = stok - NEW.qty WHERE id = NEW.suku_cadang_id;
        CALL sp_hitung_total_servis(NEW.servis_id);
    END IF;
END $$

-- AFTER DELETE detail_suku_cadang: kembalikan stok & hitung ulang total
DROP TRIGGER IF EXISTS trg_dsc_after_delete $$
CREATE TRIGGER trg_dsc_after_delete
AFTER DELETE ON detail_suku_cadang
FOR EACH ROW
BEGIN
    IF @autooto_seed IS NULL THEN
        UPDATE suku_cadang SET stok = stok + OLD.qty WHERE id = OLD.suku_cadang_id;
        CALL sp_hitung_total_servis(OLD.servis_id);
    END IF;
END $$

-- AFTER INSERT / DELETE detail_servis: hitung ulang total
DROP TRIGGER IF EXISTS trg_ds_after_insert $$
CREATE TRIGGER trg_ds_after_insert
AFTER INSERT ON detail_servis
FOR EACH ROW
BEGIN
    IF @autooto_seed IS NULL THEN
        CALL sp_hitung_total_servis(NEW.servis_id);
    END IF;
END $$

DROP TRIGGER IF EXISTS trg_ds_after_delete $$
CREATE TRIGGER trg_ds_after_delete
AFTER DELETE ON detail_servis
FOR EACH ROW
BEGIN
    IF @autooto_seed IS NULL THEN
        CALL sp_hitung_total_servis(OLD.servis_id);
    END IF;
END $$

-- ---------------------------------------------------------------------
-- AFTER INSERT servis: perbarui km_terakhir kendaraan & catat audit
-- GREATEST(): km tidak mundur jika yang dicatat servis lama.
-- ---------------------------------------------------------------------
DROP TRIGGER IF EXISTS trg_servis_after_insert $$
CREATE TRIGGER trg_servis_after_insert
AFTER INSERT ON servis
FOR EACH ROW
BEGIN
    IF @autooto_seed IS NULL THEN
        UPDATE kendaraan
           SET km_terakhir = GREATEST(km_terakhir, NEW.km_servis)
         WHERE id = NEW.kendaraan_id;

        INSERT INTO log_audit (tabel, aksi, id_data, data_lama, data_baru)
        VALUES ('servis', 'INSERT', NEW.id, NULL,
                JSON_OBJECT('no_servis', NEW.no_servis, 'kendaraan_id', NEW.kendaraan_id,
                            'bengkel_id', NEW.bengkel_id, 'dicatat_oleh', NEW.dicatat_oleh,
                            'tanggal', NEW.tanggal, 'km_servis', NEW.km_servis,
                            'total_biaya', NEW.total_biaya, 'catatan', NEW.catatan));
    END IF;
END $$

-- ---------------------------------------------------------------------
-- AFTER UPDATE servis: catat audit (data lama & baru dalam JSON).
-- Perubahan yang HANYA menyentuh total_biaya/updated_at (hasil hitung
-- ulang otomatis dari trigger detail) tidak dicatat agar log tidak
-- dibanjiri entri teknis. Operator <=> = perbandingan aman-NULL.
-- ---------------------------------------------------------------------
DROP TRIGGER IF EXISTS trg_servis_after_update $$
CREATE TRIGGER trg_servis_after_update
AFTER UPDATE ON servis
FOR EACH ROW
BEGIN
    IF @autooto_seed IS NULL AND NOT (
           OLD.no_servis    <=> NEW.no_servis
       AND OLD.kendaraan_id <=> NEW.kendaraan_id
       AND OLD.bengkel_id   <=> NEW.bengkel_id
       AND OLD.dicatat_oleh <=> NEW.dicatat_oleh
       AND OLD.tanggal      <=> NEW.tanggal
       AND OLD.km_servis    <=> NEW.km_servis
       AND OLD.catatan      <=> NEW.catatan
    ) THEN
        UPDATE kendaraan
           SET km_terakhir = GREATEST(km_terakhir, NEW.km_servis)
         WHERE id = NEW.kendaraan_id;

        INSERT INTO log_audit (tabel, aksi, id_data, data_lama, data_baru)
        VALUES ('servis', 'UPDATE', NEW.id,
                JSON_OBJECT('no_servis', OLD.no_servis, 'kendaraan_id', OLD.kendaraan_id,
                            'bengkel_id', OLD.bengkel_id, 'tanggal', OLD.tanggal,
                            'km_servis', OLD.km_servis, 'total_biaya', OLD.total_biaya,
                            'catatan', OLD.catatan),
                JSON_OBJECT('no_servis', NEW.no_servis, 'kendaraan_id', NEW.kendaraan_id,
                            'bengkel_id', NEW.bengkel_id, 'tanggal', NEW.tanggal,
                            'km_servis', NEW.km_servis, 'total_biaya', NEW.total_biaya,
                            'catatan', NEW.catatan));
    END IF;
END $$

-- BEFORE DELETE servis: kembalikan stok semua suku cadang di nota ini
DROP TRIGGER IF EXISTS trg_servis_before_delete $$
CREATE TRIGGER trg_servis_before_delete
BEFORE DELETE ON servis
FOR EACH ROW
BEGIN
    IF @autooto_seed IS NULL THEN
        UPDATE suku_cadang sc
          JOIN detail_suku_cadang d ON d.suku_cadang_id = sc.id
           SET sc.stok = sc.stok + d.qty
         WHERE d.servis_id = OLD.id;
    END IF;
END $$

-- AFTER DELETE servis: catat audit (data lama)
DROP TRIGGER IF EXISTS trg_servis_after_delete $$
CREATE TRIGGER trg_servis_after_delete
AFTER DELETE ON servis
FOR EACH ROW
BEGIN
    IF @autooto_seed IS NULL THEN
        INSERT INTO log_audit (tabel, aksi, id_data, data_lama, data_baru)
        VALUES ('servis', 'DELETE', OLD.id,
                JSON_OBJECT('no_servis', OLD.no_servis, 'kendaraan_id', OLD.kendaraan_id,
                            'bengkel_id', OLD.bengkel_id, 'dicatat_oleh', OLD.dicatat_oleh,
                            'tanggal', OLD.tanggal, 'km_servis', OLD.km_servis,
                            'total_biaya', OLD.total_biaya, 'catatan', OLD.catatan),
                NULL);
    END IF;
END $$

DELIMITER ;

-- Uji: SHOW TRIGGERS;
