# Aturan Bisnis — AutoOto

Sistem Informasi Servis & Pengingat Perawatan Kendaraan.
Setiap aturan diberi kode (AB-xx) dan ditautkan ke cara penegakannya
di database (DB) dan/atau aplikasi (APP).

## A. Pengguna

| Kode | Aturan | Penegakan |
|---|---|---|
| AB-01 | Setiap pengguna memiliki tepat satu role: `admin` atau `sopir`. Default `sopir`. | DB: `role ENUM('admin','sopir') NOT NULL DEFAULT 'sopir'` |
| AB-02 | Email pengguna unik. | DB: `UNIQUE(email)` |
| AB-03 | Registrasi publik dimatikan; akun sopir hanya dibuat oleh admin. | APP: route `register` dihapus, CRUD akun sopir khusus admin |
| AB-04 | Pengguna nonaktif (`aktif = 0`) tidak dapat login. | DB: `aktif BOOLEAN NOT NULL DEFAULT 1`; APP: cek saat login |

## B. Kendaraan

| Kode | Aturan | Penegakan |
|---|---|---|
| AB-05 | Plat nomor unik dan wajib diisi (maks. 12 karakter, mis. `BE 1234 AB`). | DB: `VARCHAR(12) NOT NULL UNIQUE` |
| AB-06 | Jenis kendaraan hanya `motor` atau `mobil`. | DB: `ENUM('motor','mobil')` |
| AB-07 | Tahun pembuatan antara 1990 dan 2100. | DB: `CHECK (tahun BETWEEN 1990 AND 2100)` |
| AB-08 | Satu sopir bertanggung jawab atas 0..N kendaraan; satu kendaraan dipegang **maksimal** satu sopir (boleh belum ada). | DB: `kendaraan.sopir_id` NULL-able FK → `users` |
| AB-09 | Jika akun sopir dihapus, kendaraannya tetap ada tetapi menjadi tanpa sopir. | DB: `ON DELETE SET NULL` |
| AB-10 | Kilometer terakhir kendaraan tidak negatif dan otomatis diperbarui dari servis terbaru. | DB: `INT UNSIGNED DEFAULT 0` + trigger `trg_servis_after_insert` |

## C. Bengkel, Jenis Servis, Suku Cadang (master)

| Kode | Aturan | Penegakan |
|---|---|---|
| AB-11 | Nomor telepon bengkel unik. | DB: `UNIQUE(no_telp)` |
| AB-12 | Nama jenis servis unik; interval hari > 0; biaya jasa standar ≥ 0. | DB: `UNIQUE`, `CHECK` |
| AB-13 | Kode suku cadang unik; harga ≥ 0; stok ≥ 0 (tidak boleh negatif). | DB: `UNIQUE`, `CHECK (harga >= 0)`, `CHECK (stok >= 0)` |
| AB-14 | Data master yang sudah dipakai di transaksi tidak boleh dihapus. | DB: FK `ON DELETE RESTRICT` dari `servis`/detail |

## D. Transaksi Servis

| Kode | Aturan | Penegakan |
|---|---|---|
| AB-15 | Setiap servis wajib untuk tepat 1 kendaraan, di tepat 1 bengkel, dicatat oleh 1 pengguna. | DB: FK `NOT NULL` |
| AB-16 | Nomor servis unik dengan format `SRV-YYYYMM-NNNN`. | DB: `UNIQUE(no_servis)`; APP: generator nomor |
| AB-17 | Satu servis berisi **1..N** jenis pekerjaan (M:N servis ↔ jenis_servis, diurai menjadi `detail_servis`). | DB: PK komposit; APP: validasi minimal 1 baris |
| AB-18 | Satu servis memakai **0..N** suku cadang (M:N servis ↔ suku_cadang, diurai menjadi `detail_suku_cadang`). | DB: PK komposit |
| AB-19 | Qty suku cadang > 0; biaya jasa ≥ 0; subtotal = qty × harga satuan. | DB: `CHECK`, generated column |
| AB-20 | Harga satuan & biaya jasa disalin ke detail saat transaksi (histori harga tidak berubah jika harga master berubah). | DB: kolom `harga_satuan`, `biaya_jasa` di detail |
| AB-21 | Pemakaian suku cadang mengurangi stok; jika stok tidak cukup, transaksi ditolak. Menghapus detail mengembalikan stok. | DB: trigger `trg_dsc_before_insert` (SIGNAL 45000), `trg_dsc_after_insert/delete` |
| AB-22 | Total biaya servis = Σ biaya jasa + Σ subtotal suku cadang, dihitung otomatis. | DB: trigger `trg_ds_*`, `trg_dsc_*` |
| AB-23 | Header + detail servis disimpan secara atomik: semua berhasil atau semua dibatalkan. | APP: `DB::transaction()` (COMMIT/ROLLBACK) |
| AB-24 | Menghapus servis ikut menghapus detailnya (dan stok dikembalikan). | DB: `ON DELETE CASCADE` di detail* |
| AB-25 | Kendaraan / bengkel yang sudah punya riwayat servis tidak bisa dihapus. | DB: `ON DELETE RESTRICT` |

> Catatan teknis AB-24: MySQL **tidak** menjalankan trigger untuk baris yang
> terhapus akibat *cascading* FK. Karena itu pengembalian stok saat servis
> dihapus dilakukan oleh trigger `trg_servis_before_delete` yang menambah
> stok sebesar qty setiap detail suku cadang (UPDATE … JOIN), lalu detail
> terhapus oleh CASCADE. (Menghapus detail lewat trigger tidak bisa, karena
> trigger detail akan meng-UPDATE `servis` yang sedang dihapus → error 1442.)

## E. Pengingat Perawatan

| Kode | Aturan | Penegakan |
|---|---|---|
| AB-26 | Jadwal servis berikutnya = tanggal servis terakhir (per kendaraan per jenis servis) + `interval_hari` jenis servis. | DB: view `v_status_pengingat` |
| AB-27 | Status: **Terlambat** jika sisa hari < 0, **Segera** jika 0–7 hari, **Aman** jika > 7 hari. | DB: function `fn_status_servis()` |

## F. Hak Akses

| Kode | Aturan | Penegakan |
|---|---|---|
| AB-28 | Sopir hanya boleh melihat & mencatat servis untuk kendaraan yang dipegangnya. | APP: Policy + scope query |
| AB-29 | Edit & hapus servis serta seluruh CRUD master hanya oleh admin. | APP: middleware `role:admin` + Policy |

## G. Audit

| Kode | Aturan | Penegakan |
|---|---|---|
| AB-30 | Setiap perubahan (UPDATE/DELETE, juga INSERT) pada tabel `servis` dicatat otomatis ke `log_audit` beserta data lama & baru (JSON). | DB: trigger `trg_servis_after_insert/update/delete` |
| AB-31 | Log audit hanya bisa dibaca, tidak bisa diubah dari aplikasi. | APP: halaman read-only |
