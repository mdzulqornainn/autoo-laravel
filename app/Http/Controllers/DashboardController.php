<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use App\Services\LaporanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Satu URL /dashboard, isi berbeda sesuai role.
 *  admin : kartu ringkasan agregasi + tabel pengingat (VIEW) + servis terbaru
 *  sopir : kendaraan miliknya, servis terdekat, total biaya
 */
class DashboardController extends Controller
{
    public function __construct(private LaporanService $laporan)
    {
    }

    public function __invoke(Request $request): View
    {
        return $request->user()->isAdmin() ? $this->admin() : $this->sopir($request);
    }

    private function admin(): View
    {
        return view('dashboard.admin', [
            'ringkasan' => $this->laporan->ringkasanAdmin(),
            'rekap' => $this->laporan->rekapStatus(),
            // 8 pengingat paling mendesak dari VIEW v_status_pengingat
            'pengingat' => DB::table('v_status_pengingat')->orderBy('sisa_hari')->limit(8)->get(),
            'terbaru' => DB::table('v_riwayat_servis')->orderByDesc('tanggal')->orderByDesc('servis_id')->limit(5)->get(),
            'stokMenipis' => $this->laporan->stokMenipis(),
        ]);
    }

    private function sopir(Request $request): View
    {
        $user = $request->user();

        // Semua pengingat untuk kendaraan sopir ini (binding sopir_id = ?)
        $pengingat = DB::table('v_status_pengingat')
            ->where('sopir_id', $user->id)
            ->orderBy('sisa_hari')
            ->get();

        $kendaraan = Kendaraan::milik($user)
            ->withCount('servis')
            ->withMax('servis', 'tanggal')
            ->orderBy('plat_nomor')
            ->get()
            ->each(function ($k) use ($pengingat) {
                // pengingat paling mendesak untuk tiap kendaraan
                $k->pengingat_terdekat = $pengingat->firstWhere('kendaraan_id', $k->id);
            });

        return view('dashboard.sopir', [
            'kendaraan' => $kendaraan,
            'terdekat' => $pengingat->first(),
            'rekap' => $this->laporan->rekapStatus($user->id),
            'ringkasan' => $this->laporan->ringkasanSopir($user->id),
            'riwayat' => DB::table('v_riwayat_servis')->where('sopir_id', $user->id)
                ->orderByDesc('tanggal')->limit(5)->get(),
        ]);
    }
}
