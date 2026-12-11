<?php

namespace App\Http\Controllers;

use App\Services\LaporanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Pengingat jadwal servis — membaca VIEW v_status_pengingat
 * (servis terakhir per kendaraan per jenis servis + tanggal berikutnya + status).
 */
class PengingatController extends Controller
{
    public function index(Request $request, LaporanService $laporan): View
    {
        $user = $request->user();

        // Validasi nilai filter (whitelist) — status di luar daftar ditolak
        $request->validate([
            'status' => ['nullable', Rule::in(['Terlambat', 'Segera', 'Aman'])],
            'jenis' => ['nullable', Rule::in(['motor', 'mobil'])],
        ]);
        $q = trim((string) $request->query('q'));

        $data = DB::table('v_status_pengingat')
            ->when($user->isSopir(), fn ($query) => $query->where('sopir_id', $user->id))
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('plat_nomor', 'like', "%{$q}%")
                  ->orWhere('merk', 'like', "%{$q}%")
                  ->orWhere('nama_jenis_servis', 'like', "%{$q}%");
            }))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->query('status')))
            ->when($request->filled('jenis'), fn ($query) => $query->where('jenis_kendaraan', $request->query('jenis')))
            ->orderBy('sisa_hari')
            ->get()
            ->groupBy('status');

        return view('pengingat.index', [
            'kelompok' => $data,
            'rekap' => $laporan->rekapStatus($user->isSopir() ? $user->id : null),
            'q' => $q,
        ]);
    }
}
