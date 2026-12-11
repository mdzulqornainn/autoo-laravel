# Normalisasi — Dokumen "Nota Servis Bengkel"

Dokumen transaksi utama AutoOto adalah **Nota Servis** yang diterima sopir
dari bengkel. Normalisasi dilakukan bertahap UNF → 1NF → 2NF → 3NF.

## 0. Dokumen Sumber (3 contoh nota)

```
┌─────────────────────────────────────────────────────────────┐
│ NOTA SERVIS                         No: SRV-202611-0001     │
│ Bengkel : Maju Motor — Jl. Teuku Umar No. 12, Bandar Lampung │
│           Telp 0721-701234                                  │
│ Tanggal : 03-11-2026          Km : 45.200                   │
│ Kendaraan: BE 1234 AB — Toyota Avanza (mobil, 2019)         │
│ Sopir   : Budi Santoso (0812-7000-1111)  Dicatat: Admin     │
├─────────────────────────────────────────────────────────────┤
│ JASA                         Interval      Biaya            │
│ JS01 Ganti Oli Mesin         90 hari       50.000           │
│ JS02 Tune Up                 180 hari     150.000           │
├─────────────────────────────────────────────────────────────┤
│ SUKU CADANG             Sat.    Qty   Harga     Subtotal    │
│ OLI-001 Oli Mesin 10W-40 liter   4    85.000    340.000     │
│ FLT-001 Filter Oli       pcs     1    45.000     45.000     │
├─────────────────────────────────────────────────────────────┤
│                                   TOTAL        585.000      │
└─────────────────────────────────────────────────────────────┘
```

| No | Bengkel | Tgl | Km | Kendaraan | Sopir | Jasa | Suku cadang | Total |
|---|---|---|---|---|---|---|---|---|
| SRV-202611-0002 | Sinar Jaya — Jl. Z.A. Pagar Alam No. 45, Bandar Lampung, 0721-781122 | 10-11-2026 | 18.350 | BE 5678 CD — Honda Vario 125 (motor, 2021) | Sari Wulandari (0813-7000-2222) | JS01 Ganti Oli Mesin 25.000; JS03 Servis Rem 40.000 | OLI-002 Oli Motor 0.8L (botol) 1 × 55.000; KMP-001 Kampas Rem Motor (set) 1 × 65.000 | 185.000 |
| SRV-202611-0003 | Maju Motor (sama seperti nota 1) | 20-11-2026 | 47.000 | BE 1234 AB (sama seperti nota 1) | Budi Santoso | JS03 Servis Rem 75.000; JS04 Spooring & Balancing 120.000 | KMP-002 Kampas Rem Mobil (set) 1 × 180.000 | 375.000 |

Perhatikan: biaya jasa **Ganti Oli** berbeda antar-nota (50.000 vs 25.000)
karena tergantung bengkel/kendaraan → biaya jasa adalah atribut transaksi,
bukan hanya atribut jenis servis.

---

## 1. UNF (Unnormalized Form)

Satu baris = satu nota. Kolom jasa dan suku cadang berupa **grup berulang**
(multivalued), sehingga tidak atomik.

**NOTA_SERVIS_UNF** (no_servis, tanggal, km_servis, plat_nomor, merk,
model, jenis_kendaraan, tahun, nama_sopir, hp_sopir, nama_bengkel,
alamat_bengkel, telp_bengkel, kota, pencatat,
{kode_jasa, nama_jasa, interval_hari, biaya_jasa},
{kode_sc, nama_sc, satuan, qty, harga_satuan, subtotal}, total_biaya)

| no_servis | tanggal | plat | … | bengkel | {jasa} | {suku cadang} | total |
|---|---|---|---|---|---|---|---|
| SRV-202611-0001 | 2026-11-03 | BE 1234 AB | … | Maju Motor | JS01 Ganti Oli 90 50000; JS02 Tune Up 180 150000 | OLI-001 Oli 10W-40 liter 4 85000 340000; FLT-001 Filter Oli pcs 1 45000 45000 | 585000 |
| SRV-202611-0002 | 2026-11-10 | BE 5678 CD | … | Sinar Jaya | JS01 Ganti Oli 90 25000; JS03 Servis Rem 120 40000 | OLI-002 Oli Motor botol 1 55000 55000; KMP-001 Kampas Rem Motor set 1 65000 65000 | 185000 |
| SRV-202611-0003 | 2026-11-20 | BE 1234 AB | … | Maju Motor | JS03 Servis Rem 120 75000; JS04 Spooring 180 120000 | KMP-002 Kampas Rem Mobil set 1 180000 180000 | 375000 |

Masalah: sel berisi banyak nilai, tidak bisa dicari/diagregasi
(mis. "berapa kali Servis Rem dilakukan?") tanpa memecah string.

---

## 2. 1NF (First Normal Form)

Syarat: semua atribut atomik, tidak ada grup berulang, ada kunci primer.

Ada **dua grup berulang yang saling independen** (jasa dan suku cadang).
Jika keduanya diratakan ke satu tabel, setiap jasa harus dipasangkan dengan
setiap suku cadang (perkalian kartesius: nota 1 → 2 × 2 = 4 baris palsu;
ini *multivalued dependency* yang membuat data rancu). Maka setiap grup
berulang diratakan ke relasinya sendiri, masing-masing membawa salinan
atribut header nota.

**R1_NOTA_JASA** (<u>no_servis</u>, <u>kode_jasa</u>, tanggal, km_servis,
plat_nomor, merk, model, jenis_kendaraan, tahun, nama_sopir, hp_sopir,
nama_bengkel, alamat_bengkel, telp_bengkel, kota, pencatat, nama_jasa,
interval_hari, biaya_jasa, total_biaya)

| no_servis | kode_jasa | tanggal | plat | merk | nama_sopir | nama_bengkel | telp_bengkel | nama_jasa | interval | biaya_jasa | total |
|---|---|---|---|---|---|---|---|---|---|---|---|
| SRV-202611-0001 | JS01 | 2026-11-03 | BE 1234 AB | Toyota | Budi Santoso | Maju Motor | 0721-701234 | Ganti Oli Mesin | 90 | 50000 | 585000 |
| SRV-202611-0001 | JS02 | 2026-11-03 | BE 1234 AB | Toyota | Budi Santoso | Maju Motor | 0721-701234 | Tune Up | 180 | 150000 | 585000 |
| SRV-202611-0002 | JS01 | 2026-11-10 | BE 5678 CD | Honda | Sari Wulandari | Sinar Jaya | 0721-781122 | Ganti Oli Mesin | 90 | 25000 | 185000 |
| SRV-202611-0002 | JS03 | 2026-11-10 | BE 5678 CD | Honda | Sari Wulandari | Sinar Jaya | 0721-781122 | Servis Rem | 120 | 40000 | 185000 |
| SRV-202611-0003 | JS03 | 2026-11-20 | BE 1234 AB | Toyota | Budi Santoso | Maju Motor | 0721-701234 | Servis Rem | 120 | 75000 | 375000 |
| SRV-202611-0003 | JS04 | 2026-11-20 | BE 1234 AB | Toyota | Budi Santoso | Maju Motor | 0721-701234 | Spooring & Balancing | 180 | 120000 | 375000 |

**R2_NOTA_SUKU_CADANG** (<u>no_servis</u>, <u>kode_sc</u>, tanggal,
km_servis, plat_nomor, …(atribut header sama)…, nama_sc, satuan, qty,
harga_satuan, subtotal, total_biaya)

| no_servis | kode_sc | tanggal | plat | nama_bengkel | nama_sc | satuan | qty | harga_satuan | subtotal |
|---|---|---|---|---|---|---|---|---|---|
| SRV-202611-0001 | OLI-001 | 2026-11-03 | BE 1234 AB | Maju Motor | Oli Mesin 10W-40 | liter | 4 | 85000 | 340000 |
| SRV-202611-0001 | FLT-001 | 2026-11-03 | BE 1234 AB | Maju Motor | Filter Oli | pcs | 1 | 45000 | 45000 |
| SRV-202611-0002 | OLI-002 | 2026-11-10 | BE 5678 CD | Sinar Jaya | Oli Motor 0.8L | botol | 1 | 55000 | 55000 |
| SRV-202611-0002 | KMP-001 | 2026-11-10 | BE 5678 CD | Sinar Jaya | Kampas Rem Motor | set | 1 | 65000 | 65000 |
| SRV-202611-0003 | KMP-002 | 2026-11-20 | BE 1234 AB | Maju Motor | Kampas Rem Mobil | set | 1 | 180000 | 180000 |

Kunci primer: R1 = (no_servis, kode_jasa); R2 = (no_servis, kode_sc).

### Dependensi Fungsional (DF) yang ditemukan
```
DF1  no_servis   → tanggal, km_servis, plat_nomor, nama_bengkel, pencatat, total_biaya
DF2  plat_nomor  → merk, model, jenis_kendaraan, tahun, nama_sopir
DF3  nama_sopir* → hp_sopir                 (*diwakili id/email pengguna)
DF4  nama_bengkel* → alamat_bengkel, telp_bengkel, kota   (*diwakili id bengkel)
DF5  kode_jasa   → nama_jasa, interval_hari
DF6  kode_sc     → nama_sc, satuan, harga (harga master saat ini)
DF7  (no_servis, kode_jasa) → biaya_jasa
DF8  (no_servis, kode_sc)   → qty, harga_satuan, subtotal
DF9  qty, harga_satuan      → subtotal      (atribut turunan)
```

### Anomali yang masih ada di 1NF
- **Insert:** jenis servis baru (mis. "Ganti Aki") atau bengkel baru tidak
  bisa disimpan sebelum ada nota yang memakainya (PK butuh no_servis).
- **Update:** bengkel Maju Motor ganti nomor telepon → harus diubah di
  semua baris nota 1 dan 3 (4 baris di R1 + 3 baris di R2); jika ada yang
  terlewat data menjadi tidak konsisten.
- **Delete:** menghapus nota SRV-202611-0002 (satu-satunya nota Honda
  Vario) ikut menghilangkan data kendaraan BE 5678 CD, sopir Sari, dan
  bengkel Sinar Jaya.

---

## 3. 2NF (Second Normal Form)

Syarat: sudah 1NF dan **tidak ada dependensi parsial** (atribut non-kunci
bergantung pada sebagian kunci komposit).

Dependensi parsial yang dihilangkan:
- DF1 (+ turunannya DF2–DF4): atribut header hanya bergantung pada
  `no_servis`, bukan pada (no_servis, kode_jasa) atau (no_servis, kode_sc).
- DF5: nama_jasa, interval_hari hanya bergantung pada `kode_jasa`.
- DF6: nama_sc, satuan hanya bergantung pada `kode_sc`.

Hasil dekomposisi:

**SERVIS_2NF** (<u>no_servis</u>, tanggal, km_servis, plat_nomor, merk,
model, jenis_kendaraan, tahun, nama_sopir, hp_sopir, nama_bengkel,
alamat_bengkel, telp_bengkel, kota, pencatat, total_biaya)

| no_servis | tanggal | km | plat | merk | model | jenis | tahun | nama_sopir | hp_sopir | nama_bengkel | alamat | telp | kota | pencatat | total |
|---|---|---|---|---|---|---|---|---|---|---|---|---|---|---|---|
| SRV-202611-0001 | 2026-11-03 | 45200 | BE 1234 AB | Toyota | Avanza | mobil | 2019 | Budi Santoso | 0812-7000-1111 | Maju Motor | Jl. Teuku Umar No. 12 | 0721-701234 | Bandar Lampung | Admin | 585000 |
| SRV-202611-0002 | 2026-11-10 | 18350 | BE 5678 CD | Honda | Vario 125 | motor | 2021 | Sari Wulandari | 0813-7000-2222 | Sinar Jaya | Jl. Z.A. Pagar Alam No. 45 | 0721-781122 | Bandar Lampung | Admin | 185000 |
| SRV-202611-0003 | 2026-11-20 | 47000 | BE 1234 AB | Toyota | Avanza | mobil | 2019 | Budi Santoso | 0812-7000-1111 | Maju Motor | Jl. Teuku Umar No. 12 | 0721-701234 | Bandar Lampung | Admin | 375000 |

**JENIS_SERVIS** (<u>kode_jasa</u>, nama_jasa, interval_hari)

| kode_jasa | nama_jasa | interval_hari |
|---|---|---|
| JS01 | Ganti Oli Mesin | 90 |
| JS02 | Tune Up | 180 |
| JS03 | Servis Rem | 120 |
| JS04 | Spooring & Balancing | 180 |

**SUKU_CADANG** (<u>kode_sc</u>, nama_sc, satuan, harga)

| kode_sc | nama_sc | satuan | harga |
|---|---|---|---|
| OLI-001 | Oli Mesin 10W-40 | liter | 85000 |
| FLT-001 | Filter Oli | pcs | 45000 |
| OLI-002 | Oli Motor 0.8L | botol | 55000 |
| KMP-001 | Kampas Rem Motor | set | 65000 |
| KMP-002 | Kampas Rem Mobil | set | 180000 |

**DETAIL_SERVIS** (<u>no_servis</u>, <u>kode_jasa</u>, biaya_jasa)

| no_servis | kode_jasa | biaya_jasa |
|---|---|---|
| SRV-202611-0001 | JS01 | 50000 |
| SRV-202611-0001 | JS02 | 150000 |
| SRV-202611-0002 | JS01 | 25000 |
| SRV-202611-0002 | JS03 | 40000 |
| SRV-202611-0003 | JS03 | 75000 |
| SRV-202611-0003 | JS04 | 120000 |

**DETAIL_SUKU_CADANG** (<u>no_servis</u>, <u>kode_sc</u>, qty, harga_satuan, subtotal)

| no_servis | kode_sc | qty | harga_satuan | subtotal |
|---|---|---|---|---|
| SRV-202611-0001 | OLI-001 | 4 | 85000 | 340000 |
| SRV-202611-0001 | FLT-001 | 1 | 45000 | 45000 |
| SRV-202611-0002 | OLI-002 | 1 | 55000 | 55000 |
| SRV-202611-0002 | KMP-001 | 1 | 65000 | 65000 |
| SRV-202611-0003 | KMP-002 | 1 | 180000 | 180000 |

> `harga_satuan` sengaja disimpan di detail (bukan hanya di SUKU_CADANG)
> karena harga master bisa berubah; nota lama harus tetap mencatat harga
> saat transaksi. Jadi `harga_satuan` bergantung penuh pada
> (no_servis, kode_sc) — bukan dependensi parsial. Hal yang sama berlaku
> untuk `biaya_jasa`.

Anomali yang hilang di 2NF: jenis servis & suku cadang baru kini bisa
disimpan tanpa nota; ganti nama jasa cukup di satu baris.

Anomali yang **masih** ada: SERVIS_2NF masih mengulang data kendaraan,
sopir, dan bengkel (nota 1 dan 3) → masih ada dependensi transitif.

---

## 4. 3NF (Third Normal Form)

Syarat: sudah 2NF dan **tidak ada dependensi transitif** (atribut
non-kunci bergantung pada atribut non-kunci lain).

Dependensi transitif di SERVIS_2NF:
```
no_servis → plat_nomor → merk, model, jenis_kendaraan, tahun     (DF2)
no_servis → plat_nomor → nama_sopir → hp_sopir                   (DF2, DF3)
no_servis → nama_bengkel → alamat, telp_bengkel, kota            (DF4)
no_servis → pencatat → (data pengguna)
```

Dekomposisi (sekaligus mengganti kunci natural dengan **surrogate key**
`id` agar FK ringkas dan perubahan plat/nama tidak merambat):

**USERS** (<u>id</u>, name, email, password, role, no_hp, aktif)

| id | name | email | role | no_hp |
|---|---|---|---|---|
| 1 | Admin AutoOto | admin@autooto.test | admin | 0811-7000-0000 |
| 2 | Budi Santoso | budi@autooto.test | sopir | 0812-7000-1111 |
| 3 | Sari Wulandari | sari@autooto.test | sopir | 0813-7000-2222 |

**KENDARAAN** (<u>id</u>, plat_nomor UNIQUE, merk, model, jenis, tahun, *sopir_id*)

| id | plat_nomor | merk | model | jenis | tahun | sopir_id |
|---|---|---|---|---|---|---|
| 1 | BE 1234 AB | Toyota | Avanza | mobil | 2019 | 2 |
| 2 | BE 5678 CD | Honda | Vario 125 | motor | 2021 | 3 |

**BENGKEL** (<u>id</u>, nama, alamat, no_telp UNIQUE, kota)

| id | nama | alamat | no_telp | kota |
|---|---|---|---|---|
| 1 | Maju Motor | Jl. Teuku Umar No. 12 | 0721-701234 | Bandar Lampung |
| 2 | Sinar Jaya | Jl. Z.A. Pagar Alam No. 45 | 0721-781122 | Bandar Lampung |

**SERVIS** (<u>id</u>, no_servis UNIQUE, *kendaraan_id*, *bengkel_id*,
*dicatat_oleh*, tanggal, km_servis, total_biaya)

| id | no_servis | kendaraan_id | bengkel_id | dicatat_oleh | tanggal | km_servis | total_biaya |
|---|---|---|---|---|---|---|---|
| 1 | SRV-202611-0001 | 1 | 1 | 1 | 2026-11-03 | 45200 | 585000 |
| 2 | SRV-202611-0002 | 2 | 2 | 1 | 2026-11-10 | 18350 | 185000 |
| 3 | SRV-202611-0003 | 1 | 1 | 1 | 2026-11-20 | 47000 | 375000 |

**JENIS_SERVIS** (<u>id</u>, nama UNIQUE, interval_hari, biaya_jasa_standar)
— `kode_jasa` JS01..JS04 diganti `id` 1..4; ditambah `biaya_jasa_standar`
sebagai nilai default saat input.

**SUKU_CADANG** (<u>id</u>, kode UNIQUE, nama, satuan, harga, stok)
— ditambah `stok` untuk kebutuhan inventori.

**DETAIL_SERVIS** (<u>*servis_id*</u>, <u>*jenis_servis_id*</u>, biaya_jasa)

**DETAIL_SUKU_CADANG** (<u>*servis_id*</u>, <u>*suku_cadang_id*</u>, qty,
harga_satuan, subtotal)

(isi kedua detail sama dengan tabel 2NF, dengan no_servis/kode diganti id.)

### Catatan atribut turunan (redundansi terkendali)
- `subtotal` = qty × harga_satuan → dibuat **generated column** (STORED),
  dihitung DBMS, tidak bisa diisi manual sehingga tidak mungkin tidak
  konsisten.
- `servis.total_biaya` = Σ biaya_jasa + Σ subtotal → disimpan untuk
  mempercepat laporan, **dijaga otomatis oleh trigger** setiap ada
  perubahan detail. Ini denormalisasi yang disengaja dan terkendali.
- `kendaraan.km_terakhir` = km_servis terbaru → juga dijaga trigger.

### Anomali yang tercegah di 3NF

| Anomali | Contoh di 1NF | Setelah 3NF |
|---|---|---|
| Insert | Tidak bisa menambah bengkel / kendaraan / sopir baru sebelum ada nota | Cukup `INSERT INTO bengkel …` |
| Update | Ganti telp Maju Motor harus di banyak baris | Cukup 1 baris di `bengkel`; nota hanya menyimpan `bengkel_id` |
| Delete | Hapus nota 0002 → data Honda Vario, Sari, Sinar Jaya hilang | Hapus `servis` id 2 → detail ikut terhapus (CASCADE), master tetap ada |

### Ringkasan hasil akhir
`users`, `kendaraan`, `bengkel`, `jenis_servis`, `suku_cadang`, `servis`,
`detail_servis`, `detail_suku_cadang` (+ `log_audit` sebagai tabel
pendukung audit) — sesuai ERD di `erd.md`. Semua relasi sudah 3NF
(bahkan BCNF: setiap determinan adalah candidate key).
