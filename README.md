# AutoOto – Sistem Informasi Servis & Pengingat Perawatan Kendaraan

Proyek UAS **Sistem Basis Data (SIF625202)** — S1 Sistem Informasi, Universitas Lampung.
Dikerjakan mandiri, Kelas **B**.

| No | Nama | NPM |
|----|------|-----|
| 1 | Muhammad Dzulqornain | 2517052047 |

AutoOto mencatat riwayat servis kendaraan operasional (motor & mobil), memotong stok
suku cadang secara otomatis, menghitung jadwal servis berikutnya
(`tanggal + interval_hari`) dan menandai status **Terlambat / Segera / Aman**.

---

## 1. Teknologi

| Komponen | Versi |
|---|---|
| PHP | 8.1 |
| Laravel | 10.x (+ Breeze, Blade, Alpine.js, Tailwind) |
| MySQL | 8.0 (Laragon) |
| Node.js | 18+ (untuk build aset Vite) |

## 2. Instalasi

```bash
composer install
npm install && npm run build
cp .env.example .env          # lalu atur DB_DATABASE=autooto, DB_USERNAME=root
php artisan key:generate
```

Buat database `autooto` (satu database untuk aplikasi maupun pengujian), lalu pilih **salah satu** cara:

**Cara A – lewat Laravel** (migration + view/SP/trigger + seed):
```bash
php artisan migrate:fresh --seed
```

**Cara B – impor file SQL manual** (urut, hasilnya identik dengan cara A):
```bash
mysql -uroot < database/sql/01_schema.sql
mysql -uroot autooto < database/sql/02_seed.sql
mysql -uroot autooto < database/sql/03_views.sql
mysql -uroot autooto < database/sql/04_functions_procedures.sql
mysql -uroot autooto < database/sql/05_triggers.sql
```

**Cara C – restore dump lengkap** (struktur + data + routine + trigger):
```bash
mysql -uroot < database/dump/autooto_dump.sql
```

Jalankan: buka `http://autooto-laravel.test` (Laragon) atau `php artisan serve`.

## 3. Akun demo

Password semua akun: **`password`**

| Role | Email | Keterangan |
|---|---|---|
| Admin | `admin@autooto.test` | akses penuh |
| Sopir | `budi@autooto.test` | 2 kendaraan (BE 1234 AB, BE 2468 GH) |
| Sopir | `sari@autooto.test` | 2 kendaraan (BE 5678 CD, Xenia) |

Registrasi publik dimatikan; akun sopir dibuat admin melalui menu **Master Data → Sopir**.

## 4. Fitur

| Peran | Fitur |
|---|---|
| Publik | Landing, Tentang, Login, halaman error 403/404/419/500 |
| Admin | Dashboard agregasi · CRUD kendaraan, bengkel, jenis servis, suku cadang, sopir · transaksi servis (detail dinamis, `DB::transaction`) · pencarian & filter (plat/merk, jenis, bengkel, rentang tanggal, status) · pengingat · laporan (per bulan, `sp_laporan_biaya`, per jenis servis, HAVING, suku cadang terlaris, stok menipis) + ekspor CSV · audit log · `/demo-keamanan` |
| Sopir | Dashboard kendaraan sendiri, servis terdekat, riwayat & total biaya · catat servis untuk kendaraannya sendiri (edit/hapus hanya admin) |

## 5. Objek database

| Jenis | Nama | File |
|---|---|---|
| Tabel (9) | users, bengkel, kendaraan, jenis_servis, suku_cadang, servis, detail_servis, detail_suku_cadang, log_audit | `01_schema.sql` |
| Constraint | PK, 6 UNIQUE, 9 CHECK, 8 FK (RESTRICT / CASCADE / SET NULL), kolom GENERATED | `01_schema.sql` |
| View (2) | `v_riwayat_servis`, `v_status_pengingat` | `03_views.sql` |
| Function (2) | `fn_status_servis`, `fn_no_servis_berikutnya` | `04_functions_procedures.sql` |
| Procedure (3) | `sp_hitung_total_servis`, `sp_laporan_biaya`, `sp_catat_servis` (transaksi + ROLLBACK) | `04_functions_procedures.sql` |
| Trigger (9) | validasi & potong/kembalikan stok, hitung total, update km, audit log | `05_triggers.sql` |
| Demo transaksi | COMMIT, ROLLBACK, stok habis | `06_demo_transaction.sql` |
| Kueri laporan | L1–L10 | `07_query_laporan.sql` |

## 6. Keamanan

- Semua kueri lewat Eloquent/Query Builder (PDO prepared statement). Kueri mentah
  (`DB::select`, `CALL sp_laporan_biaya(?, ?)`) **selalu** memakai binding `?`.
- Middleware `role`, Policy (sopir hanya datanya sendiri), CSRF, `$fillable`
  (kolom `role` & `total_biaya` tidak bisa diisi massal), Form Request berbahasa Indonesia.
- Error MySQL 1062 / 1451 / 1452 / 3819 / 45000 (SIGNAL) diterjemahkan
  `App\Support\PesanErrorDatabase` menjadi pesan ramah — aplikasi tidak crash.
- Bukti anti SQL Injection: halaman `/demo-keamanan` (admin, mode local) dan tes
  `test_sql_injection_di_pencarian_tidak_membocorkan_data`.

## 7. Pengujian

```bash
composer uji
```
`composer uji` = `php artisan test` lalu `php artisan migrate:fresh --seed`.
**Penting:** tes memakai database `autooto` yang sama dan mengosongkannya; perintah kedua
mengembalikan data seed. Jika menjalankan `php artisan test` langsung, lanjutkan dengan
`php artisan migrate:fresh --seed`. Tes mencakup CRUD, FK, UNIQUE,
CHECK, rollback stok, trigger & audit, view & SP, akses sopir (403), dan SQL injection.

## 8. Struktur dokumen

```
docs/                 aturan_bisnis, erd, normalisasi, kamus_data, query_walkthrough,
                      outline_laporan, outline_ppt
database/sql/         01–07 skrip SQL
database/dump/        autooto_dump.sql (mysqldump --routines --triggers)
desain_stitch/        rancangan UI
```
