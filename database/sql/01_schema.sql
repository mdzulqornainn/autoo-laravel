-- =====================================================================
-- AutoOto — 01_schema.sql
-- DDL lengkap: CREATE DATABASE + 9 tabel domain beserta seluruh constraint
-- (PRIMARY KEY, FOREIGN KEY + ON DELETE/ON UPDATE, UNIQUE, NOT NULL,
--  CHECK, DEFAULT, GENERATED COLUMN).
-- DBMS : MySQL 8.0 (CHECK constraint ditegakkan sejak 8.0.16)
-- Urutan import manual: 01 → 02 → 03 → 04 → 05 (06 & 07 untuk demo)
-- Catatan: di aplikasi Laravel, tabel yang sama dibuat oleh migrations
--          (database/migrations) dengan nama constraint yang identik.
-- =====================================================================

DROP DATABASE IF EXISTS autooto;
CREATE DATABASE autooto CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE autooto;

-- ---------------------------------------------------------------------
-- 1. users — pengguna (admin & sopir). Kolom email_verified_at dan
--    remember_token adalah kolom bawaan Laravel untuk autentikasi.
-- ---------------------------------------------------------------------
CREATE TABLE users (
    id                BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    name              VARCHAR(100)    NOT NULL,
    email             VARCHAR(150)    NOT NULL,
    email_verified_at TIMESTAMP       NULL,
    password          VARCHAR(255)    NOT NULL,
    role              ENUM('admin','sopir') NOT NULL DEFAULT 'sopir',
    no_hp             VARCHAR(20)     NULL,
    aktif             BOOLEAN         NOT NULL DEFAULT 1,
    remember_token    VARCHAR(100)    NULL,
    created_at        TIMESTAMP       NULL,
    updated_at        TIMESTAMP       NULL,
    CONSTRAINT pk_users       PRIMARY KEY (id),
    CONSTRAINT uq_users_email UNIQUE (email)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 2. bengkel — tempat servis
-- ---------------------------------------------------------------------
CREATE TABLE bengkel (
    id         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    nama       VARCHAR(100)    NOT NULL,
    alamat     VARCHAR(255)    NOT NULL,
    no_telp    VARCHAR(20)     NOT NULL,
    kota       VARCHAR(60)     NOT NULL DEFAULT 'Bandar Lampung',
    created_at TIMESTAMP       NULL,
    updated_at TIMESTAMP       NULL,
    CONSTRAINT pk_bengkel         PRIMARY KEY (id),
    CONSTRAINT uq_bengkel_no_telp UNIQUE (no_telp)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 3. kendaraan — satu kendaraan dipegang maksimal satu sopir (sopir_id
--    boleh NULL). Bila akun sopir dihapus, kendaraan tetap ada dan
--    sopir_id otomatis menjadi NULL (ON DELETE SET NULL).
-- ---------------------------------------------------------------------
CREATE TABLE kendaraan (
    id          BIGINT UNSIGNED   NOT NULL AUTO_INCREMENT,
    plat_nomor  VARCHAR(12)       NOT NULL,
    merk        VARCHAR(50)       NOT NULL,
    model       VARCHAR(50)       NOT NULL,
    jenis       ENUM('motor','mobil') NOT NULL,
    tahun       SMALLINT UNSIGNED NOT NULL,
    sopir_id    BIGINT UNSIGNED   NULL,
    km_terakhir INT UNSIGNED      NOT NULL DEFAULT 0,
    created_at  TIMESTAMP         NULL,
    updated_at  TIMESTAMP         NULL,
    CONSTRAINT pk_kendaraan        PRIMARY KEY (id),
    CONSTRAINT uq_kendaraan_plat   UNIQUE (plat_nomor),
    CONSTRAINT ck_kendaraan_tahun  CHECK (tahun BETWEEN 1990 AND 2100),
    CONSTRAINT fk_kendaraan_sopir  FOREIGN KEY (sopir_id) REFERENCES users (id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 4. jenis_servis — katalog pekerjaan + interval pengingat
-- ---------------------------------------------------------------------
CREATE TABLE jenis_servis (
    id                 BIGINT UNSIGNED   NOT NULL AUTO_INCREMENT,
    nama               VARCHAR(100)      NOT NULL,
    interval_hari      SMALLINT UNSIGNED NOT NULL,
    biaya_jasa_standar DECIMAL(12,2)     NOT NULL DEFAULT 0,
    CONSTRAINT pk_jenis_servis          PRIMARY KEY (id),
    CONSTRAINT uq_jenis_servis_nama     UNIQUE (nama),
    CONSTRAINT ck_jenis_servis_interval CHECK (interval_hari > 0),
    CONSTRAINT ck_jenis_servis_biaya    CHECK (biaya_jasa_standar >= 0)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 5. suku_cadang — stok tidak boleh negatif (CHECK + trigger di 05)
-- ---------------------------------------------------------------------
CREATE TABLE suku_cadang (
    id     BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    kode   VARCHAR(20)     NOT NULL,
    nama   VARCHAR(100)    NOT NULL,
    satuan VARCHAR(20)     NOT NULL,
    harga  DECIMAL(12,2)   NOT NULL,
    stok   INT             NOT NULL DEFAULT 0,
    CONSTRAINT pk_suku_cadang       PRIMARY KEY (id),
    CONSTRAINT uq_suku_cadang_kode  UNIQUE (kode),
    CONSTRAINT ck_suku_cadang_harga CHECK (harga >= 0),
    CONSTRAINT ck_suku_cadang_stok  CHECK (stok >= 0)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 6. servis — HEADER transaksi (satu baris = satu nota servis).
--    ON DELETE RESTRICT: kendaraan/bengkel/pengguna yang sudah punya
--    riwayat servis tidak bisa dihapus (riwayat tidak boleh hilang).
--    total_biaya dihitung ulang otomatis oleh trigger (lihat 05).
-- ---------------------------------------------------------------------
CREATE TABLE servis (
    id           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    no_servis    VARCHAR(20)     NOT NULL,
    kendaraan_id BIGINT UNSIGNED NOT NULL,
    bengkel_id   BIGINT UNSIGNED NOT NULL,
    dicatat_oleh BIGINT UNSIGNED NOT NULL,
    tanggal      DATE            NOT NULL,
    km_servis    INT UNSIGNED    NOT NULL DEFAULT 0,
    total_biaya  DECIMAL(14,2)   NOT NULL DEFAULT 0,
    catatan      TEXT            NULL,
    created_at   TIMESTAMP       NULL,
    updated_at   TIMESTAMP       NULL,
    CONSTRAINT pk_servis           PRIMARY KEY (id),
    CONSTRAINT uq_servis_no        UNIQUE (no_servis),
    CONSTRAINT ck_servis_total     CHECK (total_biaya >= 0),
    CONSTRAINT fk_servis_kendaraan FOREIGN KEY (kendaraan_id) REFERENCES kendaraan (id)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_servis_bengkel   FOREIGN KEY (bengkel_id) REFERENCES bengkel (id)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_servis_pencatat  FOREIGN KEY (dicatat_oleh) REFERENCES users (id)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    INDEX idx_servis_tanggal (tanggal),
    INDEX idx_servis_kendaraan_tanggal (kendaraan_id, tanggal)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 7. detail_servis — TABEL ASOSIATIF hasil penguraian M:N
--    servis ↔ jenis_servis. PK komposit = (servis_id, jenis_servis_id).
--    Detail ikut terhapus jika header dihapus (CASCADE), tetapi jenis
--    servis yang pernah dipakai tidak bisa dihapus (RESTRICT).
-- ---------------------------------------------------------------------
CREATE TABLE detail_servis (
    servis_id       BIGINT UNSIGNED NOT NULL,
    jenis_servis_id BIGINT UNSIGNED NOT NULL,
    biaya_jasa      DECIMAL(12,2)   NOT NULL,
    CONSTRAINT pk_detail_servis      PRIMARY KEY (servis_id, jenis_servis_id),
    CONSTRAINT ck_detail_servis_biaya CHECK (biaya_jasa >= 0),
    CONSTRAINT fk_ds_servis FOREIGN KEY (servis_id) REFERENCES servis (id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_ds_jenis  FOREIGN KEY (jenis_servis_id) REFERENCES jenis_servis (id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 8. detail_suku_cadang — TABEL ASOSIATIF servis ↔ suku_cadang.
--    subtotal adalah GENERATED COLUMN: dihitung DBMS dari qty*harga_satuan
--    sehingga tidak mungkin tidak konsisten.
-- ---------------------------------------------------------------------
CREATE TABLE detail_suku_cadang (
    servis_id      BIGINT UNSIGNED NOT NULL,
    suku_cadang_id BIGINT UNSIGNED NOT NULL,
    qty            INT             NOT NULL,
    harga_satuan   DECIMAL(12,2)   NOT NULL,
    subtotal       DECIMAL(14,2)   GENERATED ALWAYS AS (qty * harga_satuan) STORED,
    CONSTRAINT pk_detail_suku_cadang PRIMARY KEY (servis_id, suku_cadang_id),
    CONSTRAINT ck_dsc_qty            CHECK (qty > 0),
    CONSTRAINT ck_dsc_harga          CHECK (harga_satuan >= 0),
    CONSTRAINT fk_dsc_servis FOREIGN KEY (servis_id) REFERENCES servis (id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_dsc_suku_cadang FOREIGN KEY (suku_cadang_id) REFERENCES suku_cadang (id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 9. log_audit — diisi otomatis oleh trigger pada tabel servis.
--    Sengaja TANPA foreign key agar log tetap ada walau data sumbernya
--    sudah dihapus.
-- ---------------------------------------------------------------------
CREATE TABLE log_audit (
    id        BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    tabel     VARCHAR(50)     NOT NULL,
    aksi      ENUM('INSERT','UPDATE','DELETE') NOT NULL,
    id_data   BIGINT UNSIGNED NOT NULL,
    data_lama JSON            NULL,
    data_baru JSON            NULL,
    waktu     DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT pk_log_audit PRIMARY KEY (id),
    INDEX idx_log_audit_data (tabel, id_data)
) ENGINE=InnoDB;

-- Verifikasi cepat (untuk screenshot Bab III):
-- SHOW TABLES;
-- SHOW CREATE TABLE detail_suku_cadang;
-- SELECT TABLE_NAME, CONSTRAINT_NAME, CONSTRAINT_TYPE
--   FROM information_schema.TABLE_CONSTRAINTS
--  WHERE TABLE_SCHEMA = 'autooto' ORDER BY TABLE_NAME, CONSTRAINT_TYPE;
