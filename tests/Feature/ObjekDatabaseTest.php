<?php

namespace Tests\Feature;

use App\Support\PesanErrorDatabase;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Memastikan objek database (constraint, view, function, procedure,
 * trigger) terbentuk dan bekerja, serta error MySQL diterjemahkan
 * menjadi pesan Indonesia yang ramah.
 */
class ObjekDatabaseTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_seed_15_sampai_20_baris_per_tabel(): void
    {
        foreach (['users', 'bengkel', 'kendaraan', 'jenis_servis', 'suku_cadang', 'servis', 'detail_servis', 'detail_suku_cadang', 'log_audit'] as $tabel) {
            $n = DB::table($tabel)->count();
            $this->assertTrue($n >= 15 && $n <= 20, "$tabel berisi $n baris");
        }
    }

    public function test_semua_objek_database_terbentuk(): void
    {
        $db = DB::getDatabaseName();
        // information_schema dibaca dengan binding (?), bukan interpolasi
        $hitung = fn (string $sql) => (int) DB::selectOne($sql, [$db])->n;

        $this->assertSame(2, $hitung("SELECT COUNT(*) n FROM information_schema.views WHERE table_schema = ?"));
        $this->assertSame(9, $hitung("SELECT COUNT(*) n FROM information_schema.triggers WHERE trigger_schema = ?"));
        $this->assertSame(9, $hitung("SELECT COUNT(*) n FROM information_schema.check_constraints WHERE constraint_schema = ?"));
        $this->assertSame(2, $hitung("SELECT COUNT(*) n FROM information_schema.routines WHERE routine_schema = ? AND routine_type = 'FUNCTION'"));
        $this->assertSame(3, $hitung("SELECT COUNT(*) n FROM information_schema.routines WHERE routine_schema = ? AND routine_type = 'PROCEDURE'"));
    }

    public function test_function_status_dan_nomor_servis(): void
    {
        $this->assertSame('Terlambat', DB::selectOne('SELECT fn_status_servis(CURDATE() - INTERVAL 1 DAY) s')->s);
        $this->assertSame('Segera', DB::selectOne('SELECT fn_status_servis(CURDATE() + INTERVAL 7 DAY) s')->s);
        $this->assertSame('Aman', DB::selectOne('SELECT fn_status_servis(CURDATE() + INTERVAL 8 DAY) s')->s);
        $this->assertMatchesRegularExpression('/^SRV-\d{6}-\d{4}$/', DB::selectOne('SELECT fn_no_servis_berikutnya(CURDATE()) n')->n);
    }

    public function test_check_stok_negatif_ditolak_dan_diterjemahkan(): void
    {
        try {
            DB::table('suku_cadang')->where('id', 1)->update(['stok' => -1]);
            $this->fail('CHECK tidak berjalan');
        } catch (QueryException $e) {
            $this->assertSame(3819, $e->errorInfo[1]);
            [, $pesan] = PesanErrorDatabase::terjemahkan($e);
            $this->assertStringNotContainsString('SQLSTATE', $pesan);
        }
    }

    public function test_trigger_signal_stok_tidak_cukup_lewat_procedure(): void
    {
        $sebelum = DB::table('servis')->count();
        try {
            // suku cadang 17 (VBT-001) stoknya 0 → trigger SIGNAL 45000, SP ROLLBACK
            DB::statement('CALL sp_catat_servis(?, ?, ?, CURDATE(), ?, ?, ?, ?, ?, @id)', [1, 1, 1, 99000, 1, 50000, 17, 1]);
            $this->fail('Trigger stok tidak berjalan');
        } catch (QueryException $e) {
            $this->assertStringContainsString('Stok suku cadang tidak mencukupi', $e->getMessage());
        }
        $this->assertSame($sebelum, DB::table('servis')->count());
    }
}
