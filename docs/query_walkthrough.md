# Query Walkthrough — AutoOto

Dokumen ini menelusuri kueri-kueri penting proyek, dari DDL sampai kode aplikasi,
untuk keperluan Bab III/IV laporan dan sesi tanya-jawab demo.
Semua kode lengkap (dengan komentar) ada di `database/sql/` dan `app/`.

---

## 1. DDL & Constraint (`01_schema.sql`)

Setiap constraint **diberi nama** (`pk_`, `uq_`, `ck_`, `fk_`) agar pesan error mudah
dipetakan ke pesan Indonesia oleh `App\Support\PesanErrorDatabase`.

```sql
CREATE TABLE detail_suku_cadang (
    servis_id      BIGINT UNSIGNED NOT NULL,
    suku_cadang_id BIGINT UNSIGNED NOT NULL,
    qty            INT NOT NULL,
    harga_satuan   DECIMAL(12,2) NOT NULL,
    subtotal       DECIMAL(14,2) GENERATED ALWAYS AS (qty * harga_satuan) STORED,
    CONSTRAINT pk_detail_suku_cadang PRIMARY KEY (servis_id, suku_cadang_id),
    CONSTRAINT ck_dsc_qty   CHECK (qty > 0),
    CONSTRAINT ck_dsc_harga CHECK (harga_satuan >= 0),
    CONSTRAINT fk_dsc_servis      FOREIGN KEY (servis_id)      REFERENCES servis(id)      ON DELETE CASCADE  ON UPDATE CASCADE,
    CONSTRAINT fk_dsc_suku_cadang FOREIGN KEY (suku_cadang_id) REFERENCES suku_cadang(id) ON DELETE RESTRICT ON UPDATE CASCADE
);
```

| Konsep | Penjelasan |
|---|---|
| PK komposit | satu suku cadang hanya sekali per nota (tabel penghubung M:N) |
| `GENERATED ... STORED` | subtotal dihitung DB, tidak bisa diisi manual (error 3105) |
| CHECK | qty 0 / harga negatif ditolak di level DB (error 3819) |
| `ON DELETE CASCADE` | hapus nota → detailnya ikut terhapus |
| `ON DELETE RESTRICT` | suku cadang yang pernah dipakai tidak bisa dihapus (error 1451) |
| `ON DELETE SET NULL` (`fk_kendaraan_sopir`) | sopir dihapus → kendaraan menjadi "tanpa sopir" |
| `harga_satuan` disalin | harga historis tidak berubah walau harga master naik |

---

## 2. View

### 2.1 `v_riwayat_servis` — JOIN 5 tabel + GROUP_CONCAT
Menggabungkan servis, kendaraan, sopir, bengkel, pencatat, dan daftar jasa menjadi satu
baris per nota. Dipakai oleh halaman **Riwayat Servis**, dashboard, dan laporan sopir.

### 2.2 `v_status_pengingat` — window function
```sql
SELECT ..., DATE_ADD(t.tanggal, INTERVAL js.interval_hari DAY) AS tanggal_berikutnya,
       DATEDIFF(DATE_ADD(t.tanggal, INTERVAL js.interval_hari DAY), CURDATE()) AS sisa_hari,
       CASE WHEN ... < 0 THEN 'Terlambat' WHEN ... <= 7 THEN 'Segera' ELSE 'Aman' END AS status
FROM (
    SELECT s.id servis_id, s.kendaraan_id, s.tanggal, s.km_servis, ds.jenis_servis_id,
           ROW_NUMBER() OVER (PARTITION BY s.kendaraan_id, ds.jenis_servis_id
                              ORDER BY s.tanggal DESC, s.id DESC) AS rn
    FROM servis s JOIN detail_servis ds ON ds.servis_id = s.id
) t
JOIN kendaraan k ... JOIN jenis_servis js ... LEFT JOIN users u ...
WHERE t.rn = 1;
```
1. Subquery memberi nomor urut servis per pasangan (kendaraan, jenis servis), terbaru = 1.
2. `WHERE rn = 1` → hanya servis **terakhir**.
3. Jadwal berikutnya = tanggal + `interval_hari`; `sisa_hari` = selisih dengan hari ini.
4. CASE menentukan status. Aturannya sama dengan `fn_status_servis` (dibuktikan kueri L10
   dan tes `test_view_status_pengingat_konsisten_dengan_function`). CASE dipakai karena
   MySQL menolak view yang merujuk function yang belum dibuat (error 1305).

---

## 3. Function & Stored Procedure (`04_functions_procedures.sql`)

| Objek | Fungsi |
|---|---|
| `fn_status_servis(tanggal)` | `NOT DETERMINISTIC NO SQL` (bergantung CURDATE): Terlambat / Segera / Aman |
| `fn_no_servis_berikutnya(tanggal)` | nomor nota `SRV-YYYYMM-NNNN` (urut per bulan) |
| `sp_hitung_total_servis(id)` | total = SUM jasa + SUM subtotal suku cadang |
| `sp_laporan_biaya(tahun, bulan)` | **2 result set**: per bengkel (COUNT/SUM/AVG/MIN/MAX, `HAVING SUM > 0`) dan per jenis kendaraan; `SIGNAL` bila bulan tidak valid |
| `sp_catat_servis(...)` | transaksi lengkap di dalam DB: `START TRANSACTION` … `COMMIT`; `DECLARE EXIT HANDLER FOR SQLEXCEPTION BEGIN ROLLBACK; RESIGNAL; END` |

Catatan error 1442: di dalam `sp_catat_servis`, harga suku cadang dibaca ke variabel
`v_harga` lebih dulu, karena `INSERT ... SELECT FROM suku_cadang` bentrok dengan trigger
yang meng-UPDATE `suku_cadang`.

---

## 4. Trigger (`05_triggers.sql`) — 9 buah

| Trigger | Waktu | Tugas |
|---|---|---|
| `trg_dsc_before_insert` | BEFORE INSERT detail_suku_cadang | `SELECT ... FOR UPDATE` stok; bila kurang → `SIGNAL SQLSTATE '45000'` "Stok suku cadang tidak mencukupi: …" |
| `trg_dsc_after_insert` | AFTER INSERT | stok − qty, hitung ulang total |
| `trg_dsc_after_delete` | AFTER DELETE | stok + qty, hitung ulang total |
| `trg_ds_after_insert` / `_delete` | detail_servis | hitung ulang total |
| `trg_servis_after_insert` | servis | `km_terakhir = GREATEST(...)` + log audit INSERT |
| `trg_servis_after_update` | servis | log audit (JSON lama/baru) hanya bila kolom bisnis berubah (`<=>` aman-NULL) |
| `trg_servis_before_delete` | servis | kembalikan stok via `UPDATE ... JOIN` (trigger tidak jalan untuk baris yang terhapus oleh CASCADE) |
| `trg_servis_after_delete` | servis | log audit DELETE |

Variabel sesi `@autooto_seed = 1` membuat trigger dilewati saat seeding, sehingga data
seed historis tidak memotong stok dua kali.

---

## 5. Transaksi (`06_demo_transaction.sql` & aplikasi)

- **Demo A** – `START TRANSACTION` → insert header + detail → `COMMIT` (stok berkurang).
- **Demo B** – sama, diakhiri `ROLLBACK` → tidak ada yang tersimpan.
- **Demo C** – `CALL sp_catat_servis` dengan suku cadang stok 0 → SIGNAL 45000 → handler ROLLBACK.

Di aplikasi (`app/Services/ServisService.php`):
```php
return DB::transaction(function () use ($data, $pencatat, $servis) {
    // nomor nota dari FUNCTION, nilai tanggal lewat binding
    $no = DB::selectOne('SELECT fn_no_servis_berikutnya(?) AS nomor', [$data['tanggal']])->nomor;
    $servis = Servis::create([...]);              // INSERT header
    $servis->jenisServis()->attach($jasa);        // INSERT detail_servis   → trigger total
    $servis->sukuCadang()->attach($part);         // INSERT detail_suku_cadang → trigger stok
    return $servis->refresh();
});   // exception apa pun (mis. SIGNAL stok) → ROLLBACK otomatis
```
Controller menangkap `QueryException` dan menampilkan pesan ramah; header nota tidak
tersimpan (dibuktikan `test_stok_kurang_transaksi_dirollback_header_tidak_tersimpan`).

---

## 6. Kueri laporan (`07_query_laporan.sql` ↔ `app/Services/LaporanService.php`)

| Kode | Isi | Teknik |
|---|---|---|
| L1 | biaya per bulan | `COUNT, SUM, AVG … GROUP BY MONTH(tanggal)` |
| L2 | per bengkel | `HAVING COUNT(*) >= 2` |
| L3 | per jenis servis | `LEFT JOIN` subquery + MIN/MAX/AVG (jenis tanpa transaksi = 0) |
| L4 | kendaraan biaya > X | `GROUP BY ... HAVING SUM(total_biaya) > ?` |
| L5 | suku cadang terlaris | `SUM(qty) ... ORDER BY ... LIMIT ?` |
| L6 | stok menipis | `WHERE stok <= ?` |
| L7 | rekap status | `COUNT(*) ... FROM v_status_pengingat GROUP BY status` |
| L8 | kartu dashboard | 5 subquery skalar dalam satu SELECT |
| L9 | ringkasan sopir | agregasi dari `v_riwayat_servis WHERE sopir_id = ?` |
| L10 | panggil SP & function | `CALL sp_laporan_biaya(2026, NULL)` |

Pemanggilan SP dengan 2 result set dari PHP:
```php
$stmt = DB::getPdo()->prepare('CALL sp_laporan_biaya(?, ?)');   // prepared statement
$stmt->bindValue(1, $tahun, PDO::PARAM_INT);
$stmt->bindValue(2, $bulan, $bulan === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
$stmt->execute();
$perBengkel = $stmt->fetchAll(PDO::FETCH_OBJ);   // result set 1
$stmt->nextRowset();
$perJenis   = $stmt->fetchAll(PDO::FETCH_OBJ);   // result set 2
$stmt->closeCursor();
```

---

## 7. Keamanan kueri di aplikasi

### 7.1 Prepared statement
```php
// Query Builder: nilai $q otomatis menjadi parameter binding
DB::table('v_riwayat_servis')
    ->where(fn ($w) => $w->where('plat_nomor', 'like', "%{$q}%")->orWhere('merk', 'like', "%{$q}%"))
// SQL terkirim : ... WHERE (plat_nomor LIKE ? OR merk LIKE ?)
// Data terkirim: ["%' OR 1=1 -- %", "%' OR 1=1 -- %"]
```
Walau `$q` ditulis di dalam string PHP, yang digabung hanya karakter `%`; nilainya tetap
dikirim **terpisah** dari teks SQL, sehingga tanda kutip tidak bisa mengubah struktur kueri.

### 7.2 Pembuktian (`/demo-keamanan` & tes)
| Cara | SQL | Hasil untuk `' OR '1'='1` |
|---|---|---|
| Rentan (interpolasi) | `... WHERE plat_nomor = '' OR '1'='1'` | 18 / 18 baris **bocor** |
| Aman (binding) | `... WHERE plat_nomor = ?` + `["' OR '1'='1"]` | 0 baris |

Catatan: middleware `TrimStrings` Laravel membuang spasi akhir, sehingga payload
`' OR 1=1 -- ` menjadi `--'`; MySQL mensyaratkan spasi setelah `--`, sehingga kueri rentan
justru error, bukan bocor. Karena itu demo memakai `' OR '1'='1`. Pada pencarian aplikasi,
kedua payload menghasilkan 0 baris (tes `test_sql_injection_di_pencarian_tidak_membocorkan_data`).

### 7.3 Terjemahan error constraint
| Kode MySQL | Penyebab | Contoh pesan |
|---|---|---|
| 1062 | UNIQUE | "Plat nomor ini sudah terdaftar." (ditempel ke field) |
| 1451 | FK, data induk masih dipakai | "Bengkel ini sudah dipakai di transaksi servis sehingga tidak bisa dihapus." |
| 1452 | FK, induk tidak ada | "Data rujukan (kendaraan/bengkel/jenis servis/suku cadang) tidak ditemukan. …" |
| 3819 | CHECK | "Stok tidak boleh negatif." |
| 1644 / 45000 | SIGNAL trigger/SP | pesan dari trigger, mis. "Stok suku cadang tidak mencukupi: …" |
