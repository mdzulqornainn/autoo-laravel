<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Hak akses berbasis role, registrasi publik mati, akun nonaktif,
 * dan halaman publik/error dapat dirender.
 */
class AksesRoleTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;   // jalankan DatabaseSeeder (02_seed.sql)

    private function admin(): User
    {
        return User::where('email', 'admin@autooto.test')->firstOrFail();
    }

    private function budi(): User
    {
        return User::where('email', 'budi@autooto.test')->firstOrFail();
    }

    public function test_halaman_publik_bisa_dibuka(): void
    {
        $this->get('/')->assertOk()->assertSee('Tepat Waktu');
        $this->get('/login')->assertOk()->assertSee('Masuk ke');
    }

    public function test_registrasi_publik_dimatikan(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register', ['name' => 'x'])->assertStatus(404);
    }

    public function test_halaman_404_memakai_desain_autooto(): void
    {
        $this->get('/tidak-ada')->assertNotFound()->assertSee('Halaman atau data servis tidak ditemukan');
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_admin_login_dan_melihat_menu_admin(): void
    {
        $this->post('/login', ['email' => 'admin@autooto.test', 'password' => 'password'])
            ->assertRedirect('/dashboard');

        $this->get('/dashboard')->assertOk()->assertSee('Kelola Data')->assertSee('Audit Log');
    }

    public function test_akun_nonaktif_tidak_bisa_login(): void
    {
        $this->post('/login', ['email' => 'joko@autooto.test', 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_sopir_tidak_melihat_menu_admin(): void
    {
        $this->actingAs($this->budi())->get('/dashboard')
            ->assertOk()->assertDontSee('Kelola Data')->assertDontSee('Audit Log');
    }

    public function test_sopir_ditolak_di_halaman_admin(): void
    {
        $sopir = $this->budi();

        foreach (['/kendaraan', '/bengkel', '/jenis-servis', '/suku-cadang', '/sopir', '/laporan', '/audit-log', '/servis/1/edit'] as $url) {
            $this->actingAs($sopir)->get($url)->assertForbidden();
        }
        $this->actingAs($sopir)->delete('/servis/1')->assertForbidden();
    }

    public function test_badge_pengingat_sopir_hanya_menghitung_kendaraannya(): void
    {
        // Budi memegang Avanza (Ganti Oli terlambat) & Beat (Ganti Oli terlambat) → 2
        $this->actingAs($this->budi())->get('/profil')
            ->assertOk()->assertSee('Pengingat (2 terlambat)');
        // Admin melihat semua: 5
        $this->actingAs($this->admin())->get('/profil')
            ->assertOk()->assertSee('Pengingat (5 terlambat)');
    }
}
