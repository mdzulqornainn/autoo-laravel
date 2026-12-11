# Kamus Data — AutoOto

DBMS: MySQL 8.0 (InnoDB, utf8mb4_unicode_ci). Singkatan: PK = primary key,
FK = foreign key, UK = unique, NN = NOT NULL, AI = AUTO_INCREMENT.

## 1. `users` — pengguna sistem (admin & sopir)
| Kolom | Tipe | Constraint | Keterangan |
|---|---|---|---|
| id | BIGINT UNSIGNED | PK, AI | Identitas pengguna |
| name | VARCHAR(100) | NN | Nama lengkap |
| email | VARCHAR(150) | NN, UK | Email login |
| email_verified_at | TIMESTAMP | NULL | Kolom bawaan Laravel |
| password | VARCHAR(255) | NN | Hash bcrypt |
| role | ENUM('admin','sopir') | NN, DEFAULT 'sopir' | Hak akses |
| no_hp | VARCHAR(20) | NULL | Nomor HP |
| aktif | BOOLEAN (TINYINT(1)) | NN, DEFAULT 1 | 0 = tidak bisa login |
| remember_token | VARCHAR(100) | NULL | Bawaan Laravel |
| created_at, updated_at | TIMESTAMP | NULL | Waktu dibuat/diubah |

## 2. `bengkel` — tempat servis
| Kolom | Tipe | Constraint | Keterangan |
|---|---|---|---|
| id | BIGINT UNSIGNED | PK, AI | |
| nama | VARCHAR(100) | NN | Nama bengkel |
| alamat | VARCHAR(255) | NN | Alamat jalan |
| no_telp | VARCHAR(20) | NN, UK | Telepon bengkel |
| kota | VARCHAR(60) | NN, DEFAULT 'Bandar Lampung' | Kota |
| created_at, updated_at | TIMESTAMP | NULL | |

## 3. `kendaraan`
| Kolom | Tipe | Constraint | Keterangan |
|---|---|---|---|
| id | BIGINT UNSIGNED | PK, AI | |
| plat_nomor | VARCHAR(12) | NN, UK | Mis. `BE 1234 AB` |
| merk | VARCHAR(50) | NN | Toyota, Honda, … |
| model | VARCHAR(50) | NN | Avanza, Vario 125, … |
| jenis | ENUM('motor','mobil') | NN | Jenis kendaraan |
| tahun | SMALLINT UNSIGNED | NN, CHECK (tahun BETWEEN 1990 AND 2100) | Tahun pembuatan |
| sopir_id | BIGINT UNSIGNED | FK → users(id) ON DELETE SET NULL ON UPDATE CASCADE, NULL | Sopir penanggung jawab |
| km_terakhir | INT UNSIGNED | NN, DEFAULT 0 | Diperbarui trigger |
| created_at, updated_at | TIMESTAMP | NULL | |

## 4. `jenis_servis` — katalog jenis pekerjaan
| Kolom | Tipe | Constraint | Keterangan |
|---|---|---|---|
| id | BIGINT UNSIGNED | PK, AI | |
| nama | VARCHAR(100) | NN, UK | Ganti Oli Mesin, Tune Up, … |
| interval_hari | SMALLINT UNSIGNED | NN, CHECK (interval_hari > 0) | Jarak servis berikutnya |
| biaya_jasa_standar | DECIMAL(12,2) | NN, DEFAULT 0, CHECK (>= 0) | Default biaya jasa di form |

## 5. `suku_cadang`
| Kolom | Tipe | Constraint | Keterangan |
|---|---|---|---|
| id | BIGINT UNSIGNED | PK, AI | |
| kode | VARCHAR(20) | NN, UK | Mis. `OLI-001` |
| nama | VARCHAR(100) | NN | |
| satuan | VARCHAR(20) | NN | liter, pcs, set, botol |
| harga | DECIMAL(12,2) | NN, CHECK (harga >= 0) | Harga jual saat ini |
| stok | INT | NN, DEFAULT 0, CHECK (stok >= 0) | Dikurangi/dikembalikan trigger |

## 6. `servis` — header transaksi
| Kolom | Tipe | Constraint | Keterangan |
|---|---|---|---|
| id | BIGINT UNSIGNED | PK, AI | |
| no_servis | VARCHAR(20) | NN, UK | Format `SRV-YYYYMM-NNNN` |
| kendaraan_id | BIGINT UNSIGNED | NN, FK → kendaraan(id) ON DELETE RESTRICT ON UPDATE CASCADE | |
| bengkel_id | BIGINT UNSIGNED | NN, FK → bengkel(id) ON DELETE RESTRICT ON UPDATE CASCADE | |
| dicatat_oleh | BIGINT UNSIGNED | NN, FK → users(id) ON DELETE RESTRICT ON UPDATE CASCADE | Pengguna pencatat |
| tanggal | DATE | NN | Tanggal servis |
| km_servis | INT UNSIGNED | NN, DEFAULT 0 | Odometer saat servis |
| total_biaya | DECIMAL(14,2) | NN, DEFAULT 0, CHECK (total_biaya >= 0) | Dihitung trigger |
| catatan | TEXT | NULL | Keterangan bebas |
| created_at, updated_at | TIMESTAMP | NULL | |

Indeks tambahan: `(tanggal)`, `(kendaraan_id, tanggal)` untuk filter &
pengingat.

## 7. `detail_servis` — asosiatif servis ↔ jenis_servis
| Kolom | Tipe | Constraint | Keterangan |
|---|---|---|---|
| servis_id | BIGINT UNSIGNED | PK, FK → servis(id) ON DELETE CASCADE ON UPDATE CASCADE | |
| jenis_servis_id | BIGINT UNSIGNED | PK, FK → jenis_servis(id) ON DELETE RESTRICT ON UPDATE CASCADE | |
| biaya_jasa | DECIMAL(12,2) | NN, CHECK (biaya_jasa >= 0) | Biaya jasa pada transaksi ini |

PK komposit: `(servis_id, jenis_servis_id)` — satu jenis pekerjaan tidak
dicatat dua kali pada nota yang sama.

## 8. `detail_suku_cadang` — asosiatif servis ↔ suku_cadang
| Kolom | Tipe | Constraint | Keterangan |
|---|---|---|---|
| servis_id | BIGINT UNSIGNED | PK, FK → servis(id) ON DELETE CASCADE ON UPDATE CASCADE | |
| suku_cadang_id | BIGINT UNSIGNED | PK, FK → suku_cadang(id) ON DELETE RESTRICT ON UPDATE CASCADE | |
| qty | INT | NN, CHECK (qty > 0) | Jumlah dipakai |
| harga_satuan | DECIMAL(12,2) | NN, CHECK (harga_satuan >= 0) | Salinan harga saat transaksi |
| subtotal | DECIMAL(14,2) | GENERATED ALWAYS AS (qty * harga_satuan) STORED | Tidak bisa diisi manual |

PK komposit: `(servis_id, suku_cadang_id)`.

## 9. `log_audit` — jejak perubahan (diisi trigger)
| Kolom | Tipe | Constraint | Keterangan |
|---|---|---|---|
| id | BIGINT UNSIGNED | PK, AI | |
| tabel | VARCHAR(50) | NN | Nama tabel sumber (`servis`) |
| aksi | ENUM('INSERT','UPDATE','DELETE') | NN | Jenis perubahan |
| id_data | BIGINT UNSIGNED | NN | id baris yang berubah (tanpa FK, sengaja) |
| data_lama | JSON | NULL | Kosong untuk INSERT |
| data_baru | JSON | NULL | Kosong untuk DELETE |
| waktu | DATETIME | NN, DEFAULT CURRENT_TIMESTAMP | |

Indeks: `(tabel, id_data)`.

## Ringkasan Constraint per Jenis
| Jenis | Lokasi |
|---|---|
| PRIMARY KEY | semua tabel (komposit di 2 tabel detail) |
| FOREIGN KEY | kendaraan.sopir_id; servis.kendaraan_id, bengkel_id, dicatat_oleh; detail_servis (2); detail_suku_cadang (2) |
| ON DELETE SET NULL | kendaraan.sopir_id |
| ON DELETE RESTRICT | servis.* FK; detail → jenis_servis / suku_cadang |
| ON DELETE CASCADE | detail_servis.servis_id, detail_suku_cadang.servis_id |
| ON UPDATE CASCADE | semua FK |
| UNIQUE | users.email, kendaraan.plat_nomor, bengkel.no_telp, jenis_servis.nama, suku_cadang.kode, servis.no_servis |
| NOT NULL | lihat kolom NN |
| CHECK | kendaraan.tahun; jenis_servis.interval_hari, biaya_jasa_standar; suku_cadang.harga, stok; servis.total_biaya; detail_servis.biaya_jasa; detail_suku_cadang.qty, harga_satuan |
| DEFAULT | users.role, aktif; bengkel.kota; kendaraan.km_terakhir; jenis_servis.biaya_jasa_standar; suku_cadang.stok; servis.km_servis, total_biaya; log_audit.waktu |
| GENERATED | detail_suku_cadang.subtotal |
