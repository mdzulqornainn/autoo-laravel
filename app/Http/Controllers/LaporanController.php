<?php

namespace App\Http\Controllers;

use App\Services\LaporanService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Laporan agregasi (khusus admin):
 * biaya per bulan, SP sp_laporan_biaya (per bengkel & per jenis kendaraan),
 * per jenis servis, kendaraan dengan biaya > X (HAVING), suku cadang
 * terlaris, stok menipis. Semua bisa diekspor ke CSV.
 */
class LaporanController extends Controller
{
    public function __construct(private LaporanService $laporan)
    {
    }

    /** Ambil & validasi parameter filter laporan */
    private function filter(Request $request): array
    {
        $v = $request->validate([
            'tahun' => ['nullable', 'integer', 'between:1990,2100'],
            'bulan' => ['nullable', 'integer', 'between:1,12'],
            'min' => ['nullable', 'numeric', 'min:0'],
        ]);

        return [
            (int) ($v['tahun'] ?? date('Y')),
            isset($v['bulan']) ? (int) $v['bulan'] : null,
            (float) ($v['min'] ?? 500000),
        ];
    }

    public function index(Request $request): View
    {
        [$tahun, $bulan, $min] = $this->filter($request);

        return view('laporan.index', [
            'tahun' => $tahun,
            'bulan' => $bulan,
            'min' => $min,
            'daftarTahun' => $this->laporan->daftarTahun(),
            'perBulan' => $this->laporan->biayaPerBulan($tahun),
            'sp' => $this->laporan->spLaporanBiaya($tahun, $bulan),
            'perJenisServis' => $this->laporan->perJenisServis($tahun),
            'kendaraanMahal' => $this->laporan->kendaraanBiayaDiAtas($min),
            'terlaris' => $this->laporan->sukuCadangTerlaris(),
            'stokMenipis' => $this->laporan->stokMenipis(),
        ]);
    }

    /**
     * Ekspor CSV. Kolom dipisah titik koma (;) agar langsung rapi saat
     * dibuka di Excel berbahasa Indonesia; diawali BOM UTF-8.
     */
    public function export(Request $request, string $jenis): StreamedResponse
    {
        [$tahun, $bulan, $min] = $this->filter($request);

        $baris = match ($jenis) {
            'bulanan' => $this->laporan->biayaPerBulan($tahun),
            'bengkel' => $this->laporan->spLaporanBiaya($tahun, $bulan)['per_bengkel'],
            'jenis-servis' => $this->laporan->perJenisServis($tahun),
            'kendaraan' => $this->laporan->kendaraanBiayaDiAtas($min),
            'suku-cadang' => $this->laporan->sukuCadangTerlaris(100),
            'stok' => $this->laporan->stokMenipis(),
        };

        $namaFile = "laporan-{$jenis}-{$tahun}" . ($bulan ? '-' . str_pad($bulan, 2, '0', STR_PAD_LEFT) : '') . '.csv';

        return response()->streamDownload(function () use ($baris) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");   // BOM agar Excel membaca UTF-8
            if ($baris !== []) {
                fputcsv($out, array_keys((array) $baris[0]), ';');
                foreach ($baris as $b) {
                    fputcsv($out, array_values((array) $b), ';');
                }
            } else {
                fputcsv($out, ['Tidak ada data'], ';');
            }
            fclose($out);
        }, $namaFile, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
