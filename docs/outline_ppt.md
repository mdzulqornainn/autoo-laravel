# Outline Presentasi (12 slide) — AutoOto

Gaya: mengikuti design system AutoOto (font Outfit, ungu #5b4fe9, heading 2 baris
"light + BOLD UPPERCASE"). Durasi target ±10 menit + demo ±5 menit.

| # | Judul | Isi | Visual | Pembicara |
|---|---|---|---|---|
| 1 | **AutoOto** — Servis & Pengingat Perawatan Kendaraan | nama & NPM, MK SBD Kelas B | screenshot landing | Muhammad Dzulqornain |
| 2 | Masalah | servis terlambat, stok tak terpantau, biaya sulit direkap | 3 ikon + 1 kalimat | Muhammad Dzulqornain |
| 3 | Solusi & Aturan Bisnis | 2 role, 1 kendaraan ↔ maks 1 sopir, stok tak boleh negatif, jadwal = tanggal + interval, status Terlambat/Segera/Aman | diagram alur sederhana | Muhammad Dzulqornain |
| 4 | ERD | 9 entitas, relasi M:N lewat detail_servis & detail_suku_cadang | diagram ERD | Muhammad Dzulqornain |
| 5 | Normalisasi | nota mentah → 1NF → 2NF → 3NF (1 contoh) | tabel bertahap | Muhammad Dzulqornain |
| 6 | Constraint | 6 UNIQUE, 9 CHECK, 8 FK (CASCADE/RESTRICT/SET NULL), kolom GENERATED | tabel ringkas | Muhammad Dzulqornain |
| 7 | View & Function | `v_status_pengingat` (ROW_NUMBER + DATE_ADD + CASE), `fn_status_servis` | potongan kode + hasil | Muhammad Dzulqornain |
| 8 | Stored Procedure & Transaksi | `sp_laporan_biaya` (2 result set, HAVING), `sp_catat_servis` (ROLLBACK + RESIGNAL), `DB::transaction` | demo A/B/C | Muhammad Dzulqornain |
| 9 | Trigger & Audit | 9 trigger: cek & potong stok (SIGNAL 45000), total otomatis, km, log audit JSON | stok sebelum/sesudah, isi log | Muhammad Dzulqornain |
| 10 | Aplikasi | dashboard admin & sopir, form servis dinamis, pengingat, laporan + CSV | 4 screenshot | Muhammad Dzulqornain |
| 11 | Keamanan | prepared statement, role + policy, CSRF, `$fillable`, terjemahan error 1062/1451/3819/45000; demo `' OR '1'='1` → 18 vs 0 | screenshot `/demo-keamanan` + 53 tes lulus | Muhammad Dzulqornain |
| 12 | Kesimpulan & Terima Kasih | capaian vs rubrik, saran pengembangan, sesi tanya jawab | — | Muhammad Dzulqornain |

## Skenario demo langsung (±5 menit)
1. Login **admin@autooto.test** → dashboard (kartu agregasi, 5 terlambat).
2. Tambah servis untuk kendaraan Terlambat (1 jasa + 1 suku cadang) → nota tersimpan,
   stok berkurang, pengingat berubah menjadi Aman, log audit INSERT muncul.
3. Coba suku cadang **VBT-001** (stok 0) → pesan "Stok suku cadang tidak mencukupi", tidak ada nota tersimpan.
4. Tambah kendaraan dengan plat yang sudah ada → pesan "Plat nomor ini sudah terdaftar".
5. Hapus bengkel yang dipakai servis → ditolak dengan pesan ramah.
6. Laporan → ubah filter biaya > 800.000 (HAVING) → unduh CSV.
7. Cari `' OR 1=1 -- ` di Kendaraan → 0 hasil; buka `/demo-keamanan`.
8. Logout → login **budi@autooto.test** → hanya 2 kendaraan; buka `/kendaraan` → 403.

## Antisipasi pertanyaan
- *Kenapa total_biaya disimpan, bukan dihitung?* → denormalisasi terkontrol untuk laporan cepat; konsistensi dijaga trigger `sp_hitung_total_servis`.
- *Kenapa harga_satuan disalin ke detail?* → harga historis; bukan pelanggaran 3NF karena bergantung pada transaksi.
- *Kenapa cek stok di trigger, bukan aplikasi?* → berlaku untuk semua jalur (aplikasi, SP, SQL manual) dan dikunci `FOR UPDATE` dari race condition.
- *Kenapa view tidak memanggil fn_status_servis?* → urutan pembuatan objek (error 1305); kesetaraannya diuji.
