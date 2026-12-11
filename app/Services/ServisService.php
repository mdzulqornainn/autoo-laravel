<?php

namespace App\Services;

use App\Models\Servis;
use App\Models\SukuCadang;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Logika transaksi "Catat Servis" (ACID).
 *
 * Header servis + detail jasa + detail suku cadang disimpan di dalam
 * SATU transaksi database:
 *
 *   START TRANSACTION
 *     INSERT servis                 → trigger: km kendaraan + log audit
 *     INSERT detail_servis (N)      → trigger: hitung ulang total
 *     INSERT detail_suku_cadang (N) → trigger: cek stok (SIGNAL 45000 bila kurang),
 *                                     kurangi stok, hitung ulang total
 *   COMMIT                          ← semua berhasil
 *   ROLLBACK                        ← ada satu saja yang gagal → tidak ada yang tersimpan
 *
 * DB::transaction() otomatis COMMIT bila closure selesai tanpa exception,
 * dan otomatis ROLLBACK lalu melempar ulang exception bila terjadi error.
 */
class ServisService
{
    /**
     * @param  array  $data  hasil ServisRequest::validated()
     * @param  Servis|null  $servis  null = transaksi baru; terisi = edit
     */
    public function simpan(array $data, User $pencatat, ?Servis $servis = null): Servis
    {
        return DB::transaction(function () use ($data, $pencatat, $servis) {
            $baru = $servis === null;

            if ($baru) {
                $servis = new Servis();
                $servis->dicatat_oleh = $pencatat->id;

                // Nomor nota dari STORED FUNCTION. Tanggal dikirim lewat
                // binding "?" (prepared statement), bukan digabung ke string SQL.
                $servis->no_servis = DB::selectOne(
                    'SELECT fn_no_servis_berikutnya(?) AS nomor',
                    [$data['tanggal']]
                )->nomor;
            }

            // 1) Header
            $servis->fill([
                'kendaraan_id' => $data['kendaraan_id'],
                'bengkel_id' => $data['bengkel_id'],
                'tanggal' => $data['tanggal'],
                'km_servis' => $data['km_servis'],
                'catatan' => $data['catatan'] ?? null,
            ])->save();

            // Saat edit: hapus detail lama dulu. DELETE pada detail_suku_cadang
            // memicu trg_dsc_after_delete → stok lama DIKEMBALIKAN.
            if (! $baru) {
                $servis->sukuCadang()->detach();
                $servis->jenisServis()->detach();
            }

            // 2) Detail jasa (tabel asosiatif detail_servis)
            $jasa = [];
            foreach ($data['jasa'] as $baris) {
                $jasa[$baris['jenis_servis_id']] = ['biaya_jasa' => $baris['biaya_jasa']];
            }
            $servis->jenisServis()->attach($jasa);

            // 3) Detail suku cadang. Harga satuan disalin dari harga master
            //    saat ini (histori harga nota tidak berubah bila master diubah).
            $part = $data['part'] ?? [];
            if ($part !== []) {
                $harga = SukuCadang::whereIn('id', array_column($part, 'suku_cadang_id'))->pluck('harga', 'id');

                $detail = [];
                foreach ($part as $baris) {
                    $detail[$baris['suku_cadang_id']] = [
                        'qty' => $baris['qty'],
                        'harga_satuan' => $harga[$baris['suku_cadang_id']],
                    ];
                }
                // Jika stok kurang, trigger trg_dsc_before_insert melempar
                // SIGNAL 45000 → QueryException → seluruh transaksi di-ROLLBACK.
                $servis->sukuCadang()->attach($detail);
            }

            // total_biaya sudah dihitung trigger; ambil ulang dari database
            return $servis->refresh();
        });
    }
}
