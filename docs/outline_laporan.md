# Outline Laporan UAS — AutoOto

**Judul:** AutoOto – Sistem Informasi Servis & Pengingat Perawatan Kendaraan
**Mata kuliah:** Sistem Basis Data (SIF625202) · Kelas B · S1 Sistem Informasi, Universitas Lampung
**Penyusun:** Muhammad Dzulqornain (2517052047), dikerjakan mandiri

Tanda 📷 = screenshot yang perlu diambil. Tanda 📄 = sumber isi di repo.

---

## Halaman awal
- Sampul (logo Unila, judul, nama & NPM, prodi, tahun 2026)
- Kata pengantar · Daftar isi · Daftar gambar · Daftar tabel

## BAB I — Pendahuluan
1.1 **Latar belakang** — kendaraan operasional sering terlambat servis karena pencatatan manual
(nota kertas/spreadsheet), stok suku cadang tidak terpantau, biaya sulit direkap.
1.2 **Rumusan masalah** — bagaimana merancang basis data ternormalisasi yang menjamin integritas
data servis, stok, dan jadwal; bagaimana menyajikan pengingat & laporan biaya.
1.3 **Tujuan** — merancang ERD & skema 3NF, mengimplementasikan constraint, view, SP, trigger,
transaksi; membangun aplikasi web yang aman dari SQL injection.
1.4 **Batasan** — 2 role (admin, sopir), satu organisasi, interval berbasis hari (bukan km),
MySQL 8 + Laravel 10.
1.5 **Sistematika penulisan**

## BAB II — Landasan Teori (singkat, 2–4 hlm)
- Basis data & DBMS relasional, MySQL 8
- ERD (entitas, atribut, relasi, kardinalitas)
- Normalisasi 1NF–3NF
- SQL: DDL, DML, constraint (PK, FK, UNIQUE, CHECK)
- View, Stored Procedure, Function, Trigger
- Transaksi & ACID (COMMIT/ROLLBACK)
- SQL Injection & prepared statement
- Laravel (MVC, Eloquent, Query Builder)

## BAB III — Analisis & Perancangan
3.1 **Deskripsi sistem & aturan bisnis** — 📄 `docs/aturan_bisnis.md` (AB-01…AB-31)
3.2 **Kebutuhan fungsional per role** — tabel admin / sopir / publik (📄 README §4)
3.3 **ERD** — 📄 `docs/erd.md` (9 entitas, relasi R1–R7) · 📷 diagram ERD
3.4 **Normalisasi** — 📄 `docs/normalisasi.md`: 3 contoh nota → UNF → 1NF → 2NF → 3NF
3.5 **Skema relasional & kamus data** — 📄 `docs/kamus_data.md`
3.6 **Rancangan constraint** — tabel PK/UNIQUE/CHECK/FK + aksi ON DELETE beserta alasannya
3.7 **Rancangan view, SP, function, trigger** — tabel tujuan tiap objek (📄 `query_walkthrough.md` §2–4)
3.8 **Rancangan antarmuka** — 📷 desain Stitch (landing, dashboard, pengingat, form servis)

## BAB IV — Implementasi & Pengujian
4.1 **Lingkungan** — Laragon, PHP 8.1, MySQL 8.0.30, Laravel 10
4.2 **Implementasi DDL** — potongan `01_schema.sql` · 📷 struktur tabel di HeidiSQL/phpMyAdmin
4.3 **Data seed** — 15–20 baris per tabel · 📷 `SELECT COUNT(*)` tiap tabel
4.4 **View** — kode + 📷 hasil `SELECT * FROM v_status_pengingat`
4.5 **Function & Stored Procedure** — 📷 `CALL sp_laporan_biaya(2026, NULL)` (2 result set)
4.6 **Trigger** — 📷 stok sebelum/sesudah insert detail; 📷 error stok tidak cukup; 📷 isi `log_audit`
4.7 **Transaksi** — 📷 demo A COMMIT, B ROLLBACK, C stok habis (`06_demo_transaction.sql`)
4.8 **Kueri laporan** — L1–L10 (📄 `07_query_laporan.sql`) · 📷 hasil L4 (HAVING)
4.9 **Implementasi aplikasi** (tiap subbab: deskripsi + 📷)
  - Landing & login · Dashboard admin · Dashboard sopir
  - CRUD master (kendaraan, bengkel, jenis servis, suku cadang, sopir)
  - Form transaksi servis (detail dinamis) & nota
  - Pencarian & filter (query string) · Pengingat · Laporan + CSV · Audit log
4.10 **Keamanan**
  - Prepared statement (📄 `query_walkthrough.md` §7) · 📷 `/demo-keamanan` (18 vs 0)
  - Hak akses: 📷 sopir membuka `/kendaraan` → 403
  - Penanganan error constraint: 📷 plat duplikat, hapus bengkel terpakai, stok tidak cukup
4.11 **Pengujian otomatis** — tabel 53 tes per kategori · 📷 output `php artisan test`
4.12 **Tabel pengujian black-box** — skenario | input | hasil yang diharapkan | hasil | status

## BAB V — Penutup
5.1 Kesimpulan (jawab rumusan masalah)
5.2 Saran — pengingat berbasis km, notifikasi WhatsApp/email, multi-cabang, grafik interaktif

## Daftar Pustaka
- Elmasri & Navathe, *Fundamentals of Database Systems*
- Silberschatz, Korth, Sudarshan, *Database System Concepts*
- Dokumentasi MySQL 8.0 Reference Manual; Dokumentasi Laravel 10.x
- OWASP, *SQL Injection Prevention Cheat Sheet*

## Lampiran
- A. Skrip SQL lengkap (01–07) · B. Dump database · C. Matriks pembagian tugas (mandiri, 100%) · D. Link repo/video demo
