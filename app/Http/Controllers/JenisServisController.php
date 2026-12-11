<?php

namespace App\Http\Controllers;

use App\Http\Requests\JenisServisRequest;
use App\Models\JenisServis;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** CRUD master jenis servis (khusus admin). */
class JenisServisController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));

        // withCount('servis') → berapa kali jenis ini dikerjakan (COUNT pada detail_servis)
        $jenis = JenisServis::withCount('servis')
            ->when($q !== '', fn ($query) => $query->where('nama', 'like', "%{$q}%"))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('jenis-servis.index', compact('jenis', 'q'));
    }

    public function create(): View
    {
        return view('jenis-servis.form', ['jenisServis' => new JenisServis(['interval_hari' => 90, 'biaya_jasa_standar' => 0])]);
    }

    public function store(JenisServisRequest $request): RedirectResponse
    {
        $j = JenisServis::create($request->validated());

        return redirect()->route('jenis-servis.index')->with('success', "Jenis servis {$j->nama} berhasil ditambahkan.");
    }

    public function edit(JenisServis $jenisServis): View
    {
        return view('jenis-servis.form', compact('jenisServis'));
    }

    public function update(JenisServisRequest $request, JenisServis $jenisServis): RedirectResponse
    {
        $jenisServis->update($request->validated());

        return redirect()->route('jenis-servis.index')->with('success', "Jenis servis {$jenisServis->nama} berhasil diperbarui.");
    }

    /** Ditolak FK fk_ds_jenis (1451) bila sudah dipakai di detail_servis. */
    public function destroy(JenisServis $jenisServis): RedirectResponse
    {
        $jenisServis->delete();

        return redirect()->route('jenis-servis.index')->with('success', "Jenis servis {$jenisServis->nama} berhasil dihapus.");
    }
}
