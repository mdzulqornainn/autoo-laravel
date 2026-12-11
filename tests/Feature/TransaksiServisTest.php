<?php

namespace Tests\Feature;

use App\Models\Servis;
use App\Models\SukuCadang;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Transaksi servis: DB::transaction, trigger stok/total/audit, rollback.
 */
class TransaksiServisTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private function admin(): User
    {
        return User::where('email', 'admin@autooto.test')->first();
    }

    private function dataServis(array $ubah = []): array
    {
        return array_merge([
            'kendaraan_id' => 1, 'bengkel_id' => 1, 'tanggal' => now()->toDateString(), 'km_servis' => 50000,
            'jasa' => [['jenis_servis_id' => 1, 'biaya_jasa' => 50000], ['jenis_servis_id' => 5, 'biaya_jasa' => 30000]],
            'part' => [['suku_cadang_id' => 1, 'qty' => 4], ['suku_cadang_id' => 5, 'qty' => 1]],
        ], $ubah);
    }

    public function test_catat_servis_menyimpan_header_detail_dan_trigger_berjalan(): void
    {
        $stokOli = SukuCadang::find(1)->stok;       // 40
        $jumlahLog = DB::table('log_audit')->count();

        $res = $this->actingAs($this->admin())->post('/servis', $this->dataServis());

        $servis = Servis::latest('id')->first();
        $res->assertRedirect(route('servis.show', $servis))->assertSessionHas('success');

        // total = 50.000 + 30.000 + 4×85.000 + 45.000 = 465.000 (dihitung trigger)
        $this->assertEquals(465000, $servis->total_biaya);
        $this->assertSame(2, $servis->jenisServis()->count());
        $this->assertSame(2, $servis->sukuCadang()->count());
        // stok berkurang oleh trg_dsc_after_insert
        $this->assertSame($stokOli - 4, SukuCadang::find(1)->stok);
        // km kendaraan diperbarui trg_servis_after_insert
        $this->assertDatabaseHas('kendaraan', ['id' => 1, 'km_terakhir' => 50000]);
        // log audit INSERT ditulis trigger
        $this->assertSame($jumlahLog + 1, DB::table('log_audit')->count());
        $this->assertDatabaseHas('log_audit', ['tabel' => 'servis', 'aksi' => 'INSERT', 'id_data' => $servis->id]);
        // nomor dari fn_no_servis_berikutnya
        $this->assertMatchesRegularExpression('/^SRV-\d{6}-\d{4}$/', $servis->no_servis);
    }

    public function test_stok_kurang_transaksi_dirollback_header_tidak_tersimpan(): void
    {
        $jumlahServis = Servis::count();
        $stokOli = SukuCadang::find(1)->stok;

        // baris 1 (oli) cukup, baris 2 V-Belt (id 17) stok 0 → trigger SIGNAL 45000
        $this->actingAs($this->admin())->from('/servis/create')->post('/servis', $this->dataServis([
            'part' => [['suku_cadang_id' => 1, 'qty' => 4], ['suku_cadang_id' => 17, 'qty' => 1]],
        ]))
            ->assertRedirect('/servis/create')
            ->assertSessionHas('error', fn ($p) => str_contains($p, 'Stok suku cadang tidak mencukupi'));

        $this->assertSame($jumlahServis, Servis::count());             // header ikut batal
        $this->assertSame($stokOli, SukuCadang::find(1)->stok);        // stok oli tidak jadi berkurang
        $this->assertDatabaseMissing('log_audit', ['aksi' => 'INSERT', 'id_data' => $jumlahServis + 2]);
    }

    public function test_qty_nol_dan_biaya_negatif_ditolak(): void
    {
        $this->actingAs($this->admin())->post('/servis', $this->dataServis([
            'jasa' => [['jenis_servis_id' => 1, 'biaya_jasa' => -5000]],
            'part' => [['suku_cadang_id' => 1, 'qty' => 0]],
        ]))->assertSessionHasErrors(['jasa.0.biaya_jasa', 'part.0.qty']);
    }

    public function test_servis_tanpa_jenis_pekerjaan_ditolak(): void
    {
        $this->actingAs($this->admin())->post('/servis', $this->dataServis(['jasa' => []]))
            ->assertSessionHasErrors('jasa');
    }

    public function test_hapus_servis_mengembalikan_stok_dan_menulis_audit(): void
    {
        $stokOli = SukuCadang::find(1)->stok;   // servis 1 memakai 4 liter oli

        $this->actingAs($this->admin())->delete('/servis/1')->assertRedirect('/servis');

        $this->assertDatabaseMissing('servis', ['id' => 1]);
        $this->assertDatabaseMissing('detail_suku_cadang', ['servis_id' => 1]);   // CASCADE
        $this->assertSame($stokOli + 4, SukuCadang::find(1)->stok);
        $this->assertDatabaseHas('log_audit', ['aksi' => 'DELETE', 'id_data' => 1]);
    }

    public function test_edit_servis_mengganti_detail_dan_menyesuaikan_stok(): void
    {
        $stokOli = SukuCadang::find(1)->stok;

        // servis 1 awalnya 4 liter oli → diubah jadi 2 liter, km juga diubah
        $this->actingAs($this->admin())->put('/servis/1', $this->dataServis([
            'tanggal' => Servis::find(1)->tanggal->toDateString(), 'km_servis' => 45300,
            'jasa' => [['jenis_servis_id' => 1, 'biaya_jasa' => 50000]],
            'part' => [['suku_cadang_id' => 1, 'qty' => 2]],
        ]))->assertRedirect('/servis/1');

        $this->assertSame($stokOli + 2, SukuCadang::find(1)->stok);
        $this->assertEquals(50000 + 2 * 85000, Servis::find(1)->total_biaya);
        $this->assertDatabaseHas('log_audit', ['aksi' => 'UPDATE', 'id_data' => 1]);
    }

    public function test_sopir_hanya_bisa_mencatat_untuk_kendaraannya(): void
    {
        $budi = User::where('email', 'budi@autooto.test')->first();

        // Kendaraan 2 milik Sari → ditolak policy
        $this->actingAs($budi)->post('/servis', $this->dataServis(['kendaraan_id' => 2]))->assertForbidden();
        // Kendaraan 3 milik Budi → boleh
        $this->actingAs($budi)->post('/servis', $this->dataServis(['kendaraan_id' => 3, 'part' => []]))
            ->assertSessionHas('success');
    }

    public function test_sopir_tidak_bisa_melihat_nota_sopir_lain(): void
    {
        $budi = User::where('email', 'budi@autooto.test')->first();

        $this->actingAs($budi)->get('/servis/1')->assertOk();        // Avanza milik Budi
        $this->actingAs($budi)->get('/servis/2')->assertForbidden(); // Vario milik Sari
        $this->actingAs($budi)->get('/servis')->assertOk()
            ->assertSee('BE 1234 AB')->assertDontSee('BE 5678 CD');
    }

    public function test_halaman_form_dan_detail_terbuka(): void
    {
        $this->actingAs($this->admin());
        $this->get('/servis')->assertOk()->assertSee('v_riwayat_servis');
        $this->get('/servis/create')->assertOk();
        $this->get('/servis/1')->assertOk()->assertSee('Rp 585.000');
        $this->get('/servis/1/edit')->assertOk();
    }
}
