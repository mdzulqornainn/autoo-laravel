<?php

namespace App\Http\Controllers;

use App\Http\Requests\ServisRequest;
use App\Models\Bengkel;
use App\Models\JenisServis;
use App\Models\Kendaraan;
use App\Models\Servis;
use App\Models\SukuCadang;
use App\Services\ServisService;
use App\Support\PesanErrorDatabase;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Transaksi servis.
 *  admin : semua aksi
 *  sopir : daftar & detail servis kendaraannya, catat servis untuk kendaraannya
 */
class ServisController extends Controller
{
    public function __construct(private ServisService $service)
    {
    }

    /**
     * Daftar riwayat servis — membaca VIEW v_riwayat_servis.
     * Semua filter memakai Query Builder (binding "?"), termasuk LIKE.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $q = trim((string) $request->query('q'));

        $servis = DB::table('v_riwayat_servis')
            // sopir hanya melihat kendaraan yang dipegangnya
            ->when($user->isSopir(), fn ($query) => $query->where('sopir_id', $user->id))
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('plat_nomor', 'like', "%{$q}%")
                  ->orWhere('merk', 'like', "%{$q}%")
                  ->orWhere('model', 'like', "%{$q}%")
                  ->orWhere('no_servis', 'like', "%{$q}%");
            }))
            ->when($request->filled('jenis'), fn ($query) => $query->where('jenis_kendaraan', $request->query('jenis')))
            ->when($request->filled('bengkel'), fn ($query) => $query->where('bengkel_id', $request->integer('bengkel')))
            ->when($request->filled('dari'), fn ($query) => $query->whereDate('tanggal', '>=', $request->query('dari')))
            ->when($request->filled('sampai'), fn ($query) => $query->whereDate('tanggal', '<=', $request->query('sampai')))
            ->orderByDesc('tanggal')
            ->orderByDesc('servis_id')
            ->paginate(10)
            ->withQueryString();

        $daftarBengkel = Bengkel::orderBy('nama')->get(['id', 'nama']);

        return view('servis.index', compact('servis', 'q', 'daftarBengkel'));
    }

    public function create(Request $request): View
    {
        return view('servis.form', $this->dataForm($request, new Servis(['tanggal' => now()])));
    }

    public function store(ServisRequest $request): RedirectResponse
    {
        $data = $request->validated();

        // Policy: sopir hanya boleh mencatat untuk kendaraan miliknya (AB-28)
        $this->authorize('createFor', [Servis::class, Kendaraan::findOrFail($data['kendaraan_id'])]);

        try {
            $servis = $this->service->simpan($data, $request->user());
        } catch (QueryException $e) {
            // Transaksi SUDAH di-ROLLBACK oleh DB::transaction(); tampilkan alasan ramah
            [, $pesan] = PesanErrorDatabase::terjemahkan($e);

            return back()->withInput()->with('error', "Servis gagal disimpan, tidak ada data yang tersimpan. {$pesan}");
        }

        return redirect()->route('servis.show', $servis)
            ->with('success', "Servis {$servis->no_servis} berhasil disimpan. Total biaya Rp " . number_format($servis->total_biaya, 0, ',', '.'));
    }

    public function show(Servis $servis): View
    {
        $this->authorize('view', $servis);

        $servis->load(['kendaraan.sopir', 'bengkel', 'pencatat', 'jenisServis', 'sukuCadang']);

        // Jadwal berikutnya untuk jenis servis di nota ini — dari VIEW pengingat
        $pengingat = DB::table('v_status_pengingat')
            ->where('kendaraan_id', $servis->kendaraan_id)
            ->whereIn('jenis_servis_id', $servis->jenisServis->pluck('id'))
            ->get()
            ->keyBy('jenis_servis_id');

        return view('servis.show', compact('servis', 'pengingat'));
    }

    public function edit(Request $request, Servis $servis): View
    {
        $this->authorize('update', $servis);
        $servis->load(['jenisServis', 'sukuCadang']);

        return view('servis.form', $this->dataForm($request, $servis));
    }

    public function update(ServisRequest $request, Servis $servis): RedirectResponse
    {
        $this->authorize('update', $servis);

        try {
            $servis = $this->service->simpan($request->validated(), $request->user(), $servis);
        } catch (QueryException $e) {
            [, $pesan] = PesanErrorDatabase::terjemahkan($e);

            return back()->withInput()->with('error', "Perubahan dibatalkan (rollback). {$pesan}");
        }

        return redirect()->route('servis.show', $servis)->with('success', "Servis {$servis->no_servis} berhasil diperbarui.");
    }

    /**
     * Hapus servis: trigger trg_servis_before_delete mengembalikan stok,
     * detail terhapus otomatis (ON DELETE CASCADE), trg_servis_after_delete
     * menulis log audit.
     */
    public function destroy(Servis $servis): RedirectResponse
    {
        $this->authorize('delete', $servis);
        $servis->delete();

        return redirect()->route('servis.index')->with('success', "Servis {$servis->no_servis} berhasil dihapus dan stok suku cadang dikembalikan.");
    }

    /** Data pilihan untuk form tambah/edit. */
    private function dataForm(Request $request, Servis $servis): array
    {
        $user = $request->user();

        return [
            'servis' => $servis,
            // sopir hanya bisa memilih kendaraannya sendiri (scope milik)
            'daftarKendaraan' => Kendaraan::milik($user)->orderBy('plat_nomor')->get(),
            'daftarBengkel' => Bengkel::orderBy('nama')->get(['id', 'nama', 'kota']),
            'daftarJenis' => JenisServis::orderBy('nama')->get(),
            'daftarPart' => SukuCadang::orderBy('nama')->get(),
        ];
    }
}
