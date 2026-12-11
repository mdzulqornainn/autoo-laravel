<?php

namespace App\Http\Controllers;

use App\Http\Requests\KendaraanRequest;
use App\Models\Kendaraan;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** CRUD master kendaraan (khusus admin). */
class KendaraanController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));

        /*
         | Pencarian plat/merk/model + filter jenis & sopir.
         | where('kolom', 'like', $nilai) → Eloquent membuat prepared statement:
         |   ... WHERE (plat_nomor LIKE ? OR merk LIKE ? OR model LIKE ?)
         | sehingga input seperti  ' OR 1=1 --  hanya dianggap teks biasa.
         | withCount('servis') → subquery COUNT(*) jumlah riwayat servis.
         */
        $kendaraan = Kendaraan::with('sopir')
            ->withCount('servis')
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('plat_nomor', 'like', "%{$q}%")
                  ->orWhere('merk', 'like', "%{$q}%")
                  ->orWhere('model', 'like', "%{$q}%");
            }))
            ->when($request->filled('jenis'), fn ($query) => $query->where('jenis', $request->query('jenis')))
            ->when($request->query('sopir') === 'kosong', fn ($query) => $query->whereNull('sopir_id'))
            ->orderBy('plat_nomor')
            ->paginate(10)
            ->withQueryString();

        return view('kendaraan.index', compact('kendaraan', 'q'));
    }

    public function create(): View
    {
        return view('kendaraan.form', ['kendaraan' => new Kendaraan(), 'daftarSopir' => $this->daftarSopir()]);
    }

    public function store(KendaraanRequest $request): RedirectResponse
    {
        $k = Kendaraan::create($request->validated());

        return redirect()->route('kendaraan.index')->with('success', "Kendaraan {$k->plat_nomor} berhasil ditambahkan.");
    }

    public function edit(Kendaraan $kendaraan): View
    {
        return view('kendaraan.form', ['kendaraan' => $kendaraan, 'daftarSopir' => $this->daftarSopir()]);
    }

    public function update(KendaraanRequest $request, Kendaraan $kendaraan): RedirectResponse
    {
        $kendaraan->update($request->validated());

        return redirect()->route('kendaraan.index')->with('success', "Kendaraan {$kendaraan->plat_nomor} berhasil diperbarui.");
    }

    /**
     * Hapus kendaraan. Jika sudah punya riwayat servis, MySQL menolak
     * (FK fk_servis_kendaraan ON DELETE RESTRICT, error 1451) dan
     * Exception Handler mengubahnya menjadi pesan ramah.
     */
    public function destroy(Kendaraan $kendaraan): RedirectResponse
    {
        $kendaraan->delete();

        return redirect()->route('kendaraan.index')->with('success', "Kendaraan {$kendaraan->plat_nomor} berhasil dihapus.");
    }

    private function daftarSopir()
    {
        return User::sopir()->where('aktif', true)->orderBy('name')->get(['id', 'name']);
    }
}
