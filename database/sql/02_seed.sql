-- =====================================================================
-- AutoOto — 02_seed.sql
-- Data contoh 15–20 baris per tabel memakai INSERT.
--
-- Prinsip:
-- 1. Tanggal servis dibuat RELATIF terhadap hari ini (CURDATE() - INTERVAL
--    n DAY) agar status pengingat Terlambat/Segera/Aman selalu bervariasi
--    kapan pun demo dilakukan.
-- 2. Variabel sesi @autooto_seed = 1 membuat trigger (file 05) melewati
--    logika pengurangan stok / audit / km. Jadi hasil seed SAMA, baik
--    diimpor manual sebelum trigger dibuat (urutan 01→05) maupun dijalankan
--    Laravel setelah trigger ada (migrate:fresh --seed).
--    Nilai stok di bawah = stok SAAT INI (setelah pemakaian di seed).
-- 3. total_biaya & km_terakhir dihitung ulang di akhir file dengan UPDATE
--    agar konsisten dengan detail.
-- Password semua akun = "password" (hash bcrypt).
-- =====================================================================

SET @autooto_seed = 1;
SET @pwd = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

-- ---------------------------------------------------------------------
-- users (15): 2 admin + 13 sopir (1 nonaktif)
-- ---------------------------------------------------------------------
INSERT INTO users (id, name, email, password, role, no_hp, aktif, email_verified_at, created_at, updated_at) VALUES
( 1, 'Admin AutoOto',   'admin@autooto.test',  @pwd, 'admin', '081170000000', 1, NOW(), NOW(), NOW()),
( 2, 'Budi Santoso',    'budi@autooto.test',   @pwd, 'sopir', '081270001111', 1, NOW(), NOW(), NOW()),
( 3, 'Sari Wulandari',  'sari@autooto.test',   @pwd, 'sopir', '081370002222', 1, NOW(), NOW(), NOW()),
( 4, 'Dewi Lestari',    'dewi@autooto.test',   @pwd, 'admin', '081170003333', 1, NOW(), NOW(), NOW()),
( 5, 'Andi Pratama',    'andi@autooto.test',   @pwd, 'sopir', '082179004444', 1, NOW(), NOW(), NOW()),
( 6, 'Rizky Ramadhan',  'rizky@autooto.test',  @pwd, 'sopir', '082279005555', 1, NOW(), NOW(), NOW()),
( 7, 'Fajar Nugroho',   'fajar@autooto.test',  @pwd, 'sopir', '085279006666', 1, NOW(), NOW(), NOW()),
( 8, 'Siti Aminah',     'siti@autooto.test',   @pwd, 'sopir', '085379007777', 1, NOW(), NOW(), NOW()),
( 9, 'Agus Setiawan',   'agus@autooto.test',   @pwd, 'sopir', '081379008888', 1, NOW(), NOW(), NOW()),
(10, 'Hendra Gunawan',  'hendra@autooto.test', @pwd, 'sopir', '081279009999', 1, NOW(), NOW(), NOW()),
(11, 'Yusuf Hidayat',   'yusuf@autooto.test',  @pwd, 'sopir', '081379101010', 1, NOW(), NOW(), NOW()),
(12, 'Putri Maharani',  'putri@autooto.test',  @pwd, 'sopir', '082179111111', 1, NOW(), NOW(), NOW()),
(13, 'Joko Susilo',     'joko@autooto.test',   @pwd, 'sopir', '085279121212', 0, NOW(), NOW(), NOW()),
(14, 'Nanda Saputra',   'nanda@autooto.test',  @pwd, 'sopir', '085379131313', 1, NOW(), NOW(), NOW()),
(15, 'Wahyu Kurniawan', 'wahyu@autooto.test',  @pwd, 'sopir', '081279141414', 1, NOW(), NOW(), NOW());

-- ---------------------------------------------------------------------
-- bengkel (15) — Bandar Lampung & sekitarnya
-- ---------------------------------------------------------------------
INSERT INTO bengkel (id, nama, alamat, no_telp, kota, created_at, updated_at) VALUES
( 1, 'Maju Motor',                 'Jl. Teuku Umar No. 12, Kedaton',         '0721701234', 'Bandar Lampung', NOW(), NOW()),
( 2, 'Sinar Jaya Motor',           'Jl. Z.A. Pagar Alam No. 45, Rajabasa',   '0721781122', 'Bandar Lampung', NOW(), NOW()),
( 3, 'Rajabasa Auto Service',      'Jl. Soekarno-Hatta No. 88, Rajabasa',    '0721702345', 'Bandar Lampung', NOW(), NOW()),
( 4, 'Tunas Toyota Way Halim',     'Jl. Sultan Agung No. 3, Way Halim',      '0721787000', 'Bandar Lampung', NOW(), NOW()),
( 5, 'AHASS Kedaton',              'Jl. Teuku Umar No. 101, Kedaton',        '0721704567', 'Bandar Lampung', NOW(), NOW()),
( 6, 'Planet Ban Antasari',        'Jl. Pangeran Antasari No. 20, Tanjung Baru', '0721261234', 'Bandar Lampung', NOW(), NOW()),
( 7, 'Bengkel Berkah Tanjung Karang','Jl. Kartini No. 55, Tanjung Karang',   '0721252345', 'Bandar Lampung', NOW(), NOW()),
( 8, 'Yamaha Flagship Lampung',    'Jl. Raden Intan No. 70, Enggal',         '0721263456', 'Bandar Lampung', NOW(), NOW()),
( 9, 'Honda Lampung Service',      'Jl. Ikan Tenggiri No. 9, Teluk Betung',  '0721484567', 'Bandar Lampung', NOW(), NOW()),
(10, 'Bengkel Sejahtera Way Kandis','Jl. Pulau Sebesi No. 14, Sukarame',     '0721771234', 'Bandar Lampung', NOW(), NOW()),
(11, 'Auto2000 Lampung',           'Jl. Yos Sudarso No. 1, Panjang',         '0721488000', 'Bandar Lampung', NOW(), NOW()),
(12, 'Bengkel Mandiri Sukarame',   'Jl. Ryacudu No. 30, Sukarame',           '0721773456', 'Bandar Lampung', NOW(), NOW()),
(13, 'Bengkel Sumber Rejeki',      'Jl. Imam Bonjol No. 210, Kemiling',      '0721271234', 'Bandar Lampung', NOW(), NOW()),
(14, 'Bengkel Jaya Abadi',         'Jl. A.H. Nasution No. 5',                '072541234',  'Metro',          NOW(), NOW()),
(15, 'Natar Motor',                'Jl. Raya Natar No. 77',                  '072191234',  'Lampung Selatan', NOW(), NOW());

-- ---------------------------------------------------------------------
-- kendaraan (18) — km_terakhir diisi 0 lalu dihitung di akhir file.
-- Kendaraan 15 & 16 belum punya sopir (sopir_id NULL).
-- ---------------------------------------------------------------------
INSERT INTO kendaraan (id, plat_nomor, merk, model, jenis, tahun, sopir_id, created_at, updated_at) VALUES
( 1, 'BE 1234 AB', 'Toyota',     'Avanza',       'mobil', 2019,    2, NOW(), NOW()),
( 2, 'BE 5678 CD', 'Honda',      'Vario 125',    'motor', 2021,    3, NOW(), NOW()),
( 3, 'BE 2468 GH', 'Honda',      'Beat',         'motor', 2020,    2, NOW(), NOW()),
( 4, 'BE 1357 JK', 'Daihatsu',   'Xenia',        'mobil', 2018,    3, NOW(), NOW()),
( 5, 'BE 8899 KL', 'Mitsubishi', 'Xpander',      'mobil', 2022,    5, NOW(), NOW()),
( 6, 'BE 4321 MN', 'Yamaha',     'NMAX',         'motor', 2022,    6, NOW(), NOW()),
( 7, 'B 1987 PQR', 'Toyota',     'Innova',       'mobil', 2017,    7, NOW(), NOW()),
( 8, 'BE 7766 RS', 'Suzuki',     'Ertiga',       'mobil', 2020,    8, NOW(), NOW()),
( 9, 'BE 3344 TU', 'Yamaha',     'Aerox',        'motor', 2023,    9, NOW(), NOW()),
(10, 'BE 5511 UV', 'Honda',      'Brio',         'mobil', 2021,   10, NOW(), NOW()),
(11, 'B 2233 WXY', 'Honda',      'PCX 160',      'motor', 2021,   11, NOW(), NOW()),
(12, 'BE 9090 XY', 'Toyota',     'Rush',         'mobil', 2019,   12, NOW(), NOW()),
(13, 'BE 6611 ZA', 'Suzuki',     'Satria F150',  'motor', 2016,   14, NOW(), NOW()),
(14, 'BE 1122 AC', 'Daihatsu',   'Gran Max',     'mobil', 2015,   15, NOW(), NOW()),
(15, 'BE 3030 BD', 'Kawasaki',   'KLX 150',      'motor', 2019, NULL, NOW(), NOW()),
(16, 'BE 4747 CE', 'Toyota',     'Hilux',        'mobil', 2018, NULL, NOW(), NOW()),
(17, 'B 1001 DFG', 'Isuzu',      'Elf',          'mobil', 2016,   13, NOW(), NOW()),
(18, 'BE 8080 EF', 'Honda',      'Supra X 125',  'motor', 2014,    5, NOW(), NOW());

-- ---------------------------------------------------------------------
-- jenis_servis (15)
-- ---------------------------------------------------------------------
INSERT INTO jenis_servis (id, nama, interval_hari, biaya_jasa_standar) VALUES
( 1, 'Ganti Oli Mesin',        90,  50000),
( 2, 'Tune Up',               180, 150000),
( 3, 'Servis Rem',            120,  75000),
( 4, 'Spooring & Balancing',  180, 120000),
( 5, 'Ganti Filter Udara',    180,  30000),
( 6, 'Ganti Busi',            365,  25000),
( 7, 'Servis AC',             180, 100000),
( 8, 'Ganti Aki',             730,  30000),
( 9, 'Kuras Radiator',        365,  75000),
(10, 'Ganti Oli Transmisi',   365,  60000),
(11, 'Servis CVT',            120,  50000),
(12, 'Ganti Rantai & Gir',    365,  40000),
(13, 'Rotasi Ban',            120,  40000),
(14, 'Ganti Minyak Rem',      365,  50000),
(15, 'Servis Injeksi',        180,  80000);

-- ---------------------------------------------------------------------
-- suku_cadang (18) — stok = stok saat ini. RTN-001 & CLN-001 menipis,
-- VBT-001 habis (dipakai untuk demo trigger "stok tidak mencukupi").
-- ---------------------------------------------------------------------
INSERT INTO suku_cadang (id, kode, nama, satuan, harga, stok) VALUES
( 1, 'OLI-001', 'Oli Mesin 10W-40',        'liter',  85000, 40),
( 2, 'OLI-002', 'Oli Motor 0.8L',          'botol',  55000, 30),
( 3, 'OLI-003', 'Oli Gardan Motor',        'botol',  20000, 25),
( 4, 'OLI-004', 'Oli Transmisi ATF',       'liter',  95000, 15),
( 5, 'FLT-001', 'Filter Oli Mobil',        'pcs',    45000, 20),
( 6, 'FLT-002', 'Filter Udara Mobil',      'pcs',    90000, 12),
( 7, 'FLT-003', 'Filter Udara Motor',      'pcs',    55000, 10),
( 8, 'BSI-001', 'Busi Iridium Mobil',      'pcs',   110000, 16),
( 9, 'BSI-002', 'Busi Motor',              'pcs',    25000, 30),
(10, 'KMP-001', 'Kampas Rem Motor',        'set',    65000, 14),
(11, 'KMP-002', 'Kampas Rem Mobil',        'set',   180000,  8),
(12, 'AKI-001', 'Aki Mobil NS40',          'pcs',   750000,  4),
(13, 'AKI-002', 'Aki Motor GTZ5S',         'pcs',   250000,  5),
(14, 'RTN-001', 'Rantai + Gir Set',        'set',   320000,  3),
(15, 'MRM-001', 'Minyak Rem DOT 4',        'botol',  45000, 10),
(16, 'CLN-001', 'Coolant Radiator',        'liter',  35000,  2),
(17, 'VBT-001', 'V-Belt CVT',              'pcs',   140000,  0),
(18, 'FRE-001', 'Freon AC R134a',          'kaleng',120000,  6);

-- ---------------------------------------------------------------------
-- servis (16) — header. Komentar "→" menunjukkan status pengingat yang
-- diharapkan untuk jenis servis di nota tsb (sisa = interval − umur).
-- no_servis = SRV-<tahun-bulan tanggal servis>-<nomor urut>.
-- ---------------------------------------------------------------------
INSERT INTO servis (id, no_servis, kendaraan_id, bengkel_id, dicatat_oleh, tanggal, km_servis, catatan, created_at, updated_at) VALUES
( 1, CONCAT('SRV-', DATE_FORMAT(CURDATE() - INTERVAL 100 DAY, '%Y%m'), '-0001'),  1,  1, 1, CURDATE() - INTERVAL 100 DAY,  45200, 'Servis berkala, oli + tune up',     NOW(), NOW()), -- oli: Terlambat
( 2, CONCAT('SRV-', DATE_FORMAT(CURDATE() - INTERVAL  85 DAY, '%Y%m'), '-0002'),  2,  2, 3, CURDATE() - INTERVAL  85 DAY,  18350, 'Dicatat sendiri oleh sopir',        NOW(), NOW()), -- oli: Segera
( 3, CONCAT('SRV-', DATE_FORMAT(CURDATE() - INTERVAL  30 DAY, '%Y%m'), '-0003'),  1,  1, 1, CURDATE() - INTERVAL  30 DAY,  47000, 'Rem berdecit',                      NOW(), NOW()), -- rem: Aman
( 4, CONCAT('SRV-', DATE_FORMAT(CURDATE() - INTERVAL  95 DAY, '%Y%m'), '-0004'),  3,  5, 2, CURDATE() - INTERVAL  95 DAY,  22100, NULL,                                NOW(), NOW()), -- oli: Terlambat
( 5, CONCAT('SRV-', DATE_FORMAT(CURDATE() - INTERVAL 176 DAY, '%Y%m'), '-0005'),  4,  4, 1, CURDATE() - INTERVAL 176 DAY,  61000, 'Mesin brebet saat dingin',          NOW(), NOW()), -- tune up: Segera
( 6, CONCAT('SRV-', DATE_FORMAT(CURDATE() - INTERVAL  40 DAY, '%Y%m'), '-0006'),  5, 11, 4, CURDATE() - INTERVAL  40 DAY,  15400, NULL,                                NOW(), NOW()), -- oli: Aman
( 7, CONCAT('SRV-', DATE_FORMAT(CURDATE() - INTERVAL 125 DAY, '%Y%m'), '-0007'),  6,  8, 1, CURDATE() - INTERVAL 125 DAY,  12500, 'Tarikan berat, ganti v-belt',       NOW(), NOW()), -- CVT: Terlambat
( 8, CONCAT('SRV-', DATE_FORMAT(CURDATE() - INTERVAL 115 DAY, '%Y%m'), '-0008'),  7,  6, 4, CURDATE() - INTERVAL 115 DAY,  98000, NULL,                                NOW(), NOW()), -- rotasi: Segera
( 9, CONCAT('SRV-', DATE_FORMAT(CURDATE() - INTERVAL 200 DAY, '%Y%m'), '-0009'),  8,  7, 1, CURDATE() - INTERVAL 200 DAY,  54000, 'AC kurang dingin',                  NOW(), NOW()), -- AC: Terlambat
(10, CONCAT('SRV-', DATE_FORMAT(CURDATE() - INTERVAL  20 DAY, '%Y%m'), '-0010'),  9,  8, 1, CURDATE() - INTERVAL  20 DAY,   8000, NULL,                                NOW(), NOW()), -- oli: Aman
(11, CONCAT('SRV-', DATE_FORMAT(CURDATE() - INTERVAL  60 DAY, '%Y%m'), '-0011'), 10,  9, 1, CURDATE() - INTERVAL  60 DAY,  30500, NULL,                                NOW(), NOW()), -- oli: Aman
(12, CONCAT('SRV-', DATE_FORMAT(CURDATE() - INTERVAL  10 DAY, '%Y%m'), '-0012'), 11,  5, 1, CURDATE() - INTERVAL  10 DAY,  25000, 'Lampu check engine menyala',        NOW(), NOW()), -- injeksi: Aman
(13, CONCAT('SRV-', DATE_FORMAT(CURDATE() - INTERVAL 360 DAY, '%Y%m'), '-0013'), 12,  3, 4, CURDATE() - INTERVAL 360 DAY,  72000, 'Aki soak + radiator',               NOW(), NOW()), -- radiator: Segera, aki: Aman
(14, CONCAT('SRV-', DATE_FORMAT(CURDATE() - INTERVAL 370 DAY, '%Y%m'), '-0014'), 13, 10, 1, CURDATE() - INTERVAL 370 DAY,  41000, NULL,                                NOW(), NOW()), -- rantai: Terlambat
(15, CONCAT('SRV-', DATE_FORMAT(CURDATE() - INTERVAL   5 DAY, '%Y%m'), '-0015'), 14, 12, 1, CURDATE() - INTERVAL   5 DAY, 150300, 'Kendaraan operasional',             NOW(), NOW()), -- oli: Aman
(16, CONCAT('SRV-', DATE_FORMAT(CURDATE() - INTERVAL   3 DAY, '%Y%m'), '-0016'),  2,  2, 3, CURDATE() - INTERVAL   3 DAY,  18900, 'Kampas rem depan tipis',            NOW(), NOW()); -- rem: Aman

-- ---------------------------------------------------------------------
-- detail_servis (20) — M:N servis ↔ jenis_servis.
-- biaya_jasa bisa berbeda dari biaya standar (tergantung bengkel).
-- ---------------------------------------------------------------------
INSERT INTO detail_servis (servis_id, jenis_servis_id, biaya_jasa) VALUES
( 1,  1,  50000), ( 1,  2, 150000),
( 2,  1,  25000), ( 2, 11,  50000),
( 3,  3,  75000),
( 4,  1,  25000),
( 5,  2, 175000), ( 5,  5,  30000),
( 6,  1,  60000),
( 7, 11,  60000),
( 8, 13,  40000),
( 9,  7, 100000),
(10,  1,  25000),
(11,  1,  55000),
(12, 15,  80000),
(13,  8,  30000), (13,  9,  75000),
(14, 12,  40000),
(15,  1,  50000),
(16,  3,  40000);

-- ---------------------------------------------------------------------
-- detail_suku_cadang (20) — kolom subtotal TIDAK diisi (generated).
-- ---------------------------------------------------------------------
INSERT INTO detail_suku_cadang (servis_id, suku_cadang_id, qty, harga_satuan) VALUES
( 1,  1, 4,  85000), ( 1,  5, 1,  45000),
( 2,  2, 1,  55000), ( 2,  3, 1,  20000),
( 3, 11, 1, 180000),
( 4,  2, 1,  55000),
( 5,  6, 1,  90000), ( 5,  8, 4, 110000),
( 6,  1, 4,  85000), ( 6,  5, 1,  45000),
( 7, 17, 1, 140000),
( 9, 18, 1, 120000),
(10,  2, 1,  55000),
(11,  1, 3,  85000),
(12,  9, 1,  25000),
(13, 12, 1, 750000), (13, 16, 2,  35000),
(14, 14, 1, 320000),
(15,  1, 4,  85000),
(16, 10, 1,  65000);

-- ---------------------------------------------------------------------
-- Hitung ulang kolom turunan agar konsisten dengan detail
-- ---------------------------------------------------------------------
-- total_biaya = Σ biaya jasa + Σ subtotal suku cadang (subquery berkorelasi)
UPDATE servis s
SET s.total_biaya =
      (SELECT COALESCE(SUM(ds.biaya_jasa), 0) FROM detail_servis ds WHERE ds.servis_id = s.id)
    + (SELECT COALESCE(SUM(dsc.subtotal), 0) FROM detail_suku_cadang dsc WHERE dsc.servis_id = s.id);

-- km_terakhir = km tertinggi dari riwayat servis kendaraan tsb
UPDATE kendaraan k
JOIN (SELECT kendaraan_id, MAX(km_servis) AS km_max FROM servis GROUP BY kendaraan_id) x
  ON x.kendaraan_id = k.id
SET k.km_terakhir = x.km_max;

-- ---------------------------------------------------------------------
-- log_audit (15) — riwayat contoh (pada operasi nyata diisi trigger).
-- Baris terakhir: servis id 17 yang pernah dibuat lalu dihapus.
-- ---------------------------------------------------------------------
INSERT INTO log_audit (tabel, aksi, id_data, data_lama, data_baru, waktu)
SELECT 'servis', 'INSERT', s.id, NULL,
       JSON_OBJECT('no_servis', s.no_servis, 'kendaraan_id', s.kendaraan_id, 'bengkel_id', s.bengkel_id,
                   'tanggal', s.tanggal, 'km_servis', s.km_servis, 'total_biaya', s.total_biaya),
       TIMESTAMP(s.tanggal, '10:00:00')
FROM servis s
WHERE s.id <= 12
ORDER BY s.id;

INSERT INTO log_audit (tabel, aksi, id_data, data_lama, data_baru, waktu) VALUES
('servis', 'UPDATE', 3,
    JSON_OBJECT('km_servis', 46900, 'catatan', NULL),
    JSON_OBJECT('km_servis', 47000, 'catatan', 'Rem berdecit'),
    TIMESTAMP(CURDATE() - INTERVAL 29 DAY, '09:15:00')),
('servis', 'UPDATE', 6,
    JSON_OBJECT('bengkel_id', 4),
    JSON_OBJECT('bengkel_id', 11),
    TIMESTAMP(CURDATE() - INTERVAL 39 DAY, '14:20:00')),
('servis', 'DELETE', 17,
    JSON_OBJECT('no_servis', 'SRV-DUPLIKAT', 'kendaraan_id', 5, 'catatan', 'Input ganda, dihapus admin'),
    NULL,
    TIMESTAMP(CURDATE() - INTERVAL 38 DAY, '08:05:00'));

-- id 17 sudah "terpakai" oleh servis yang dihapus (lihat log di atas),
-- jadi servis baru dimulai dari id 18 — persis seperti AUTO_INCREMENT
-- yang tidak pernah memakai ulang id.
ALTER TABLE servis AUTO_INCREMENT = 18;

SET @autooto_seed = NULL;
