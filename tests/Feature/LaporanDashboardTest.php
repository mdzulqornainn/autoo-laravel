<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\LaporanService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Dashboard, pengingat (VIEW), laporan (SP + HAVING), ekspor CSV,
 * audit log, dan pembuktian anti SQL Injection.
 */
class LaporanDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private function admin(): User
    {
        return User::where('email', 'admin@autooto.test')->first();
    }

    private function budi(): User
    {
        return User::where('email', 'budi@autooto.test')->first();
    }

    public function test_dashboard_admin_menampilkan_ringkasan_agregasi(): void
    {
        $this->actingAs($this->admin())->get('/dashboard')->assertOk()
            ->assertViewHas('ringkasan', fn ($r) => $r->total_kendaraan == 18 && $r->terlambat == 5)
            ->assertSee('Total Kendaraan')->assertSee('Pengingat');
    }

    public function test_dashboard_sopir_hanya_kendaraannya(): void
    {
        $this->actingAs($this->budi())->get('/dashboard')->assertOk()
            ->assertSee('BE 1234 AB')->assertSee('BE 2468 GH')
            ->assertDontSee('BE 5678 CD')
            ->assertViewHas('kendaraan', fn ($k) => $k->count() === 2);
    }

    public function test_pengingat_filter_status_dan_scope_sopir(): void
    {
        $this->actingAs($this->admin())->get('/pengingat?status=Terlambat')->assertOk()
            ->assertViewHas('kelompok', fn ($g) => $g->keys()->all() === ['Terlambat'] && $g['Terlambat']->count() === 5);

        $this->actingAs($this->budi())->get('/pengingat')->assertOk()
            ->assertViewHas('kelompok', fn ($g) => $g->flatten()->pluck('sopir_id')->unique()->all() === [2]);

        // nilai status di luar whitelist ditolak validasi
        $this->actingAs($this->admin())->get('/pengingat?status=Hacked')->assertSessionHasErrors('status');
    }

    public function test_view_status_pengingat_konsisten_dengan_function(): void
    {
        $beda = \DB::select('SELECT COUNT(*) AS n FROM v_status_pengingat WHERE status <> fn_status_servis(tanggal_berikutnya)');
        $this->assertSame(0, (int) $beda[0]->n);
    }

    public function test_stored_procedure_laporan_mengembalikan_dua_result_set(): void
    {
        $sp = app(LaporanService::class)->spLaporanBiaya((int) date('Y'), null);

        $this->assertNotEmpty($sp['per_bengkel']);
        $this->assertCount(2, $sp['per_jenis_kendaraan']);   // motor & mobil
        // total kedua result set harus sama dengan SUM langsung dari tabel
        $sum = \DB::table('servis')->whereYear('tanggal', date('Y'))->sum('total_biaya');
        $this->assertEquals($sum, collect($sp['per_bengkel'])->sum('total_biaya'));
        $this->assertEquals($sum, collect($sp['per_jenis_kendaraan'])->sum('total_biaya'));
    }

    public function test_halaman_laporan_dan_having(): void
    {
        $this->actingAs($this->admin())->get('/laporan?min=800000')->assertOk()
            ->assertSee('sp_laporan_biaya')
            // HAVING SUM > 800.000 → hanya Rush (925rb) dan Avanza (840rb)
            ->assertViewHas('kendaraanMahal', fn ($k) => collect($k)->pluck('plat_nomor')->sort()->values()->all() === ['BE 1234 AB', 'BE 9090 XY']);

        $this->actingAs($this->admin())->get('/laporan?bulan=13')->assertSessionHasErrors('bulan');
    }

    public function test_export_csv(): void
    {
        $res = $this->actingAs($this->admin())->get('/laporan/export/stok');
        $res->assertOk()->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $csv = $res->streamedContent();
        $this->assertStringContainsString('kode;nama;satuan;harga;stok', $csv);
        $this->assertStringContainsString('VBT-001', $csv);

        $this->actingAs($this->admin())->get('/laporan/export/rahasia')->assertNotFound();
    }

    public function test_audit_log_read_only_dan_filter(): void
    {
        $this->actingAs($this->admin())->get('/audit-log?aksi=DELETE')->assertOk()
            ->assertSee('SRV-DUPLIKAT')
            ->assertViewHas('log', fn ($l) => $l->total() === 1);

        // tidak ada route untuk mengubah/menghapus log sama sekali
        $this->actingAs($this->admin())->delete('/audit-log/1')->assertNotFound();
        $this->actingAs($this->admin())->put('/audit-log/1')->assertNotFound();
    }

    /**
     * Rubrik keamanan: input  ' OR 1=1 --  di pencarian TIDAK membocorkan data.
     */
    public function test_sql_injection_di_pencarian_tidak_membocorkan_data(): void
    {
        $serangan = "' OR 1=1 -- ";

        // Pencarian kendaraan (admin): 0 hasil, bukan 18
        $this->actingAs($this->admin())->get('/kendaraan?q=' . urlencode($serangan))->assertOk()
            ->assertViewHas('kendaraan', fn ($p) => $p->total() === 0);

        // Pencarian servis oleh sopir: tetap 0, data sopir lain tidak bocor
        $this->actingAs($this->budi())->get('/servis?q=' . urlencode($serangan))->assertOk()
            ->assertViewHas('servis', fn ($p) => $p->total() === 0)
            ->assertDontSee('BE 5678 CD');

        // Variasi lain: UNION & komentar
        $this->actingAs($this->admin())->get('/servis?q=' . urlencode("x' UNION SELECT * FROM users -- "))->assertOk()
            ->assertViewHas('servis', fn ($p) => $p->total() === 0);

        // Tabel tetap utuh
        $this->assertDatabaseCount('kendaraan', 18);
    }

    public function test_halaman_demo_keamanan_membuktikan_perbedaan(): void
    {
        $this->actingAs($this->admin())->get('/demo-keamanan?plat=' . urlencode("' OR '1'='1"))->assertOk()
            ->assertViewHas('hasilRentan', fn ($r) => count($r) === 18)   // cara rentan bocor semua
            ->assertViewHas('hasilAman', fn ($r) => count($r) === 0);     // prepared statement aman

        $this->actingAs($this->budi())->get('/demo-keamanan')->assertForbidden();
    }
}
