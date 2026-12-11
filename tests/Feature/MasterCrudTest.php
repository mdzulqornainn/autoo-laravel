<?php

namespace Tests\Feature;

use App\Models\Bengkel;
use App\Models\Kendaraan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * CRUD master relasional + penanganan error constraint (tanpa crash).
 */
class MasterCrudTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::where('email', 'admin@autooto.test')->first());
    }

    public function test_semua_halaman_master_terbuka(): void
    {
        foreach (['kendaraan', 'bengkel', 'jenis-servis', 'suku-cadang', 'sopir'] as $m) {
            $this->get("/{$m}")->assertOk();
            $this->get("/{$m}/create")->assertOk();
        }
        $this->get('/kendaraan/1/edit')->assertOk()->assertSee('BE 1234 AB');
    }

    public function test_tambah_kendaraan_dengan_sopir(): void
    {
        $this->post('/kendaraan', [
            'plat_nomor' => 'be 999 zz', 'merk' => 'Honda', 'model' => 'Scoopy',
            'jenis' => 'motor', 'tahun' => 2022, 'sopir_id' => 2,
        ])->assertRedirect('/kendaraan')->assertSessionHas('success');

        // plat dinormalisasi huruf besar, relasi ke sopir tersimpan
        $this->assertDatabaseHas('kendaraan', ['plat_nomor' => 'BE 999 ZZ', 'sopir_id' => 2]);
    }

    public function test_plat_duplikat_ditolak_oleh_unique_database(): void
    {
        $this->from('/kendaraan/create')->post('/kendaraan', [
            'plat_nomor' => 'BE 1234 AB', 'merk' => 'X', 'model' => 'Y', 'jenis' => 'mobil', 'tahun' => 2020,
        ])
            ->assertRedirect('/kendaraan/create')
            ->assertSessionHasErrors(['plat_nomor' => 'Plat nomor ini sudah terdaftar.']);

        $this->assertSame(1, Kendaraan::where('plat_nomor', 'BE 1234 AB')->count());
    }

    public function test_tahun_di_luar_rentang_ditolak_validasi(): void
    {
        $this->post('/kendaraan', [
            'plat_nomor' => 'BE 1 A', 'merk' => 'X', 'model' => 'Y', 'jenis' => 'mobil', 'tahun' => 1980,
        ])->assertSessionHasErrors('tahun');
    }

    public function test_hapus_bengkel_yang_dipakai_servis_ditolak_fk(): void
    {
        $this->from('/bengkel')->delete('/bengkel/1')
            ->assertRedirect('/bengkel')
            ->assertSessionHas('error', 'Bengkel ini sudah dipakai di transaksi servis sehingga tidak bisa dihapus.');

        $this->assertDatabaseHas('bengkel', ['id' => 1]);
    }

    public function test_hapus_bengkel_yang_belum_dipakai_berhasil(): void
    {
        $b = Bengkel::create(['nama' => 'Bengkel Baru', 'alamat' => 'Jl. Uji', 'no_telp' => '0721000999', 'kota' => 'Metro']);

        $this->delete("/bengkel/{$b->id}")->assertSessionHas('success');
        $this->assertDatabaseMissing('bengkel', ['id' => $b->id]);
    }

    public function test_biaya_negatif_dan_interval_nol_ditolak(): void
    {
        $this->post('/jenis-servis', ['nama' => 'Uji', 'interval_hari' => 0, 'biaya_jasa_standar' => -1000])
            ->assertSessionHasErrors(['interval_hari', 'biaya_jasa_standar']);
    }

    public function test_hapus_suku_cadang_yang_pernah_dipakai_ditolak(): void
    {
        $this->delete('/suku-cadang/1')->assertSessionHas('error');
        $this->assertDatabaseHas('suku_cadang', ['id' => 1]);
    }

    public function test_buat_sopir_baru_role_selalu_sopir(): void
    {
        $this->post('/sopir', [
            'name' => 'Sopir Uji', 'email' => 'uji@autooto.test', 'aktif' => '1',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
            'role' => 'admin',   // upaya menyusupkan role → harus diabaikan
        ])->assertRedirect('/sopir');

        $this->assertDatabaseHas('users', ['email' => 'uji@autooto.test', 'role' => 'sopir']);
    }

    public function test_hapus_sopir_kendaraannya_menjadi_tanpa_sopir(): void
    {
        // Wahyu (id 15) memegang kendaraan 14 dan belum pernah mencatat servis
        $this->delete('/sopir/15')->assertSessionHas('success');
        $this->assertNull(Kendaraan::find(14)->sopir_id);   // ON DELETE SET NULL
    }

    public function test_hapus_sopir_yang_pernah_mencatat_servis_ditolak(): void
    {
        // Sari (id 3) pernah mencatat servis → FK fk_servis_pencatat RESTRICT
        $this->delete('/sopir/3')->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => 3]);
    }

    public function test_akun_admin_tidak_bisa_diedit_lewat_menu_sopir(): void
    {
        $this->get('/sopir/1/edit')->assertNotFound();
    }
}
