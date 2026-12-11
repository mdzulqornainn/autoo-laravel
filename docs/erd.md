# ERD — AutoOto

Notasi: **Crow's Foot** (Mermaid `erDiagram`).
Jumlah entitas: **9** (7 entitas inti + 2 tabel asosiatif hasil penguraian M:N).

Simbol Mermaid: `||` = tepat satu, `o|` = nol atau satu, `|{` = satu atau
banyak, `o{` = nol atau banyak. Garis `--` = relasi identifying (FK menjadi
bagian PK), `..` = non-identifying.

```mermaid
erDiagram
    USERS ||--o{ SERVIS : "mencatat"
    USERS |o..o{ KENDARAAN : "memegang"
    KENDARAAN ||--o{ SERVIS : "diservis"
    BENGKEL ||--o{ SERVIS : "menangani"
    SERVIS ||--|{ DETAIL_SERVIS : "berisi jasa"
    JENIS_SERVIS ||--o{ DETAIL_SERVIS : "dipakai di"
    SERVIS ||--o{ DETAIL_SUKU_CADANG : "memakai"
    SUKU_CADANG ||--o{ DETAIL_SUKU_CADANG : "dipakai di"
    SERVIS ||..o{ LOG_AUDIT : "dicatat (via trigger)"

    USERS {
        BIGINT id PK
        VARCHAR name "NOT NULL"
        VARCHAR email UK "NOT NULL"
        VARCHAR password "NOT NULL"
        ENUM role "admin|sopir, DEFAULT sopir"
        VARCHAR no_hp "NULL"
        BOOLEAN aktif "DEFAULT 1"
    }
    KENDARAAN {
        BIGINT id PK
        VARCHAR plat_nomor UK "VARCHAR(12) NOT NULL"
        VARCHAR merk "NOT NULL"
        VARCHAR model "NOT NULL"
        ENUM jenis "motor|mobil"
        SMALLINT tahun "CHECK 1990-2100"
        BIGINT sopir_id FK "NULL, SET NULL"
        INT km_terakhir "UNSIGNED DEFAULT 0"
    }
    BENGKEL {
        BIGINT id PK
        VARCHAR nama "NOT NULL"
        VARCHAR alamat "NOT NULL"
        VARCHAR no_telp UK "NOT NULL"
        VARCHAR kota "NOT NULL"
    }
    JENIS_SERVIS {
        BIGINT id PK
        VARCHAR nama UK "NOT NULL"
        SMALLINT interval_hari "CHECK > 0"
        DECIMAL biaya_jasa_standar "CHECK >= 0"
    }
    SUKU_CADANG {
        BIGINT id PK
        VARCHAR kode UK "NOT NULL"
        VARCHAR nama "NOT NULL"
        VARCHAR satuan "NOT NULL"
        DECIMAL harga "CHECK >= 0"
        INT stok "CHECK >= 0, DEFAULT 0"
    }
    SERVIS {
        BIGINT id PK
        VARCHAR no_servis UK "SRV-YYYYMM-NNNN"
        BIGINT kendaraan_id FK "RESTRICT"
        BIGINT bengkel_id FK "RESTRICT"
        BIGINT dicatat_oleh FK "RESTRICT"
        DATE tanggal "NOT NULL"
        INT km_servis "UNSIGNED"
        DECIMAL total_biaya "DEFAULT 0, CHECK >= 0"
        TEXT catatan "NULL"
    }
    DETAIL_SERVIS {
        BIGINT servis_id PK, FK "CASCADE"
        BIGINT jenis_servis_id PK, FK "RESTRICT"
        DECIMAL biaya_jasa "CHECK >= 0"
    }
    DETAIL_SUKU_CADANG {
        BIGINT servis_id PK, FK "CASCADE"
        BIGINT suku_cadang_id PK, FK "RESTRICT"
        INT qty "CHECK > 0"
        DECIMAL harga_satuan "CHECK >= 0"
        DECIMAL subtotal "GENERATED qty*harga_satuan"
    }
    LOG_AUDIT {
        BIGINT id PK
        VARCHAR tabel "NOT NULL"
        ENUM aksi "INSERT|UPDATE|DELETE"
        BIGINT id_data "NOT NULL"
        JSON data_lama "NULL"
        JSON data_baru "NULL"
        DATETIME waktu "DEFAULT CURRENT_TIMESTAMP"
    }
```

> Kolom `created_at`/`updated_at` (timestamps) ada di users, kendaraan,
> bengkel, servis — tidak digambar agar diagram ringkas (lihat kamus data).

## Penjelasan Relasi, Kardinalitas & Partisipasi

| # | Relasi | Kardinalitas | Partisipasi | Implementasi |
|---|---|---|---|---|
| R1 | USERS (sopir) **memegang** KENDARAAN | 1 : N (sopir 0..1 — kendaraan 0..N) | Keduanya **parsial**: sopir boleh belum punya kendaraan; kendaraan boleh belum punya sopir | `kendaraan.sopir_id` FK NULL, `ON DELETE SET NULL ON UPDATE CASCADE` |
| R2 | USERS **mencatat** SERVIS | 1 : N | USERS parsial (tidak semua user mencatat); SERVIS **total** (setiap servis wajib punya pencatat) | `servis.dicatat_oleh` FK NOT NULL, `ON DELETE RESTRICT` |
| R3 | KENDARAAN **diservis** SERVIS | 1 : N | KENDARAAN parsial (kendaraan baru belum pernah servis); SERVIS **total** | `servis.kendaraan_id` FK NOT NULL, `RESTRICT` |
| R4 | BENGKEL **menangani** SERVIS | 1 : N | BENGKEL parsial; SERVIS **total** | `servis.bengkel_id` FK NOT NULL, `RESTRICT` |
| R5 | SERVIS ↔ JENIS_SERVIS | **M : N** → diurai jadi `DETAIL_SERVIS` | SERVIS **total** (min. 1 jenis pekerjaan); JENIS_SERVIS parsial | PK komposit `(servis_id, jenis_servis_id)`; FK servis `CASCADE`, FK jenis `RESTRICT` |
| R6 | SERVIS ↔ SUKU_CADANG | **M : N** → diurai jadi `DETAIL_SUKU_CADANG` | Keduanya **parsial** (servis boleh tanpa suku cadang) | PK komposit `(servis_id, suku_cadang_id)`; FK servis `CASCADE`, FK suku cadang `RESTRICT` |
| R7 | SERVIS → LOG_AUDIT | 1 : N (logis) | Parsial | **Tanpa FK** secara sengaja: log harus tetap ada walau servis sudah dihapus. Dihubungkan oleh `tabel='servis'` + `id_data` |

### Mengapa M:N diurai
Satu nota servis bisa berisi banyak jenis pekerjaan (ganti oli, tune up,
servis rem) dan satu jenis pekerjaan muncul di banyak nota. Relasi M:N
tidak bisa diwakili langsung oleh FK, sehingga dibuat **tabel asosiatif**
yang PK-nya komposit dari kedua FK. Tabel asosiatif juga menyimpan atribut
milik relasinya: `biaya_jasa` (harga jasa saat itu) dan `qty`,
`harga_satuan`, `subtotal`.

### Entitas lemah
`DETAIL_SERVIS` dan `DETAIL_SUKU_CADANG` bergantung eksistensi pada
`SERVIS` (identifying relationship): PK-nya memuat `servis_id`, dan baris
detail ikut terhapus bila servis dihapus (`ON DELETE CASCADE`).

## Tabel Framework (di luar ERD)
`migrations`, `password_reset_tokens`, `failed_jobs`,
`personal_access_tokens` (serta `sessions`/`cache`/`jobs` bila driver
database dipakai) dibuat otomatis oleh
Laravel untuk kebutuhan framework (riwayat migrasi, sesi login, antrean,
reset password). Tabel tersebut **bukan** bagian domain bisnis sehingga
tidak dimasukkan ke ERD maupun normalisasi.
