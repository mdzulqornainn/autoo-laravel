<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Halaman PEMBUKTIAN anti SQL Injection (khusus admin & hanya APP_ENV=local).
 *
 * Membandingkan dua cara mencari kendaraan berdasarkan plat nomor:
 *  A. RENTAN  : input digabung langsung ke string SQL (string interpolation)
 *  B. AMAN    : input dikirim sebagai parameter binding "?" (prepared statement)
 *
 * Kueri A HANYA ada di halaman demo ini untuk perbandingan dan hanya
 * membaca (SELECT) tabel kendaraan. Seluruh fitur aplikasi memakai cara B.
 */
class DemoKeamananController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless(app()->environment('local', 'testing'), 404);

        // Payload klasik. (Catatan: middleware TrimStrings membuang spasi akhir,
        // sehingga "' OR 1=1 -- " menjadi "--'" yang bukan komentar MySQL →
        // kueri rentan error. Payload di bawah tidak butuh komentar.)
        $input = (string) $request->query('plat', "' OR '1'='1");
        $total = DB::table('kendaraan')->count();

        // ---------- A. CARA RENTAN (JANGAN DITIRU) ----------
        // Input menjadi bagian dari teks SQL. Dengan input  ' OR '1'='1
        // kueri berubah menjadi: ... WHERE plat_nomor = '' OR '1'='1'
        // → kondisi selalu benar, SEMUA baris bocor.
        $sqlRentan = "SELECT id, plat_nomor, merk, model FROM kendaraan WHERE plat_nomor = '" . $input . "'";
        try {
            $hasilRentan = DB::select($sqlRentan);
            $errorRentan = null;
        } catch (\Throwable $e) {
            $hasilRentan = [];
            $errorRentan = 'Kueri rusak/ditolak MySQL (input mengubah struktur SQL).';
        }

        // ---------- B. CARA AMAN (dipakai di seluruh aplikasi) ----------
        // SQL dan data dikirim TERPISAH ke MySQL. Tanda kutip di input
        // hanyalah karakter biasa, bukan bagian dari perintah SQL.
        $sqlAman = 'SELECT id, plat_nomor, merk, model FROM kendaraan WHERE plat_nomor = ?';
        $hasilAman = DB::select($sqlAman, [$input]);

        // Bentuk Eloquent/Query Builder yang setara (juga prepared statement)
        $sqlBuilder = DB::table('kendaraan')->where('plat_nomor', $input)->toSql();

        return view('demo-keamanan', compact(
            'input', 'total', 'sqlRentan', 'hasilRentan', 'errorRentan', 'sqlAman', 'hasilAman', 'sqlBuilder'
        ));
    }
}
