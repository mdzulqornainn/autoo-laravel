<?php

namespace App\Http\Controllers;

use App\Http\Requests\SukuCadangRequest;
use App\Models\SukuCadang;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** CRUD master suku cadang (khusus admin). */
class SukuCadangController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));

        $sukuCadang = SukuCadang::withCount('servis')
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('kode', 'like', "%{$q}%")->orWhere('nama', 'like', "%{$q}%");
            }))
            // filter stok menipis: stok <= ? (batas dikirim sebagai binding)
            ->when($request->boolean('menipis'), fn ($query) => $query->where('stok', '<=', SukuCadang::BATAS_STOK_MENIPIS))
            ->orderBy('kode')
            ->paginate(10)
            ->withQueryString();

        return view('suku-cadang.index', compact('sukuCadang', 'q'));
    }

    public function create(): View
    {
        return view('suku-cadang.form', ['sukuCadang' => new SukuCadang(['stok' => 0])]);
    }

    public function store(SukuCadangRequest $request): RedirectResponse
    {
        $s = SukuCadang::create($request->validated());

        return redirect()->route('suku-cadang.index')->with('success', "Suku cadang {$s->kode} berhasil ditambahkan.");
    }

    public function edit(SukuCadang $sukuCadang): View
    {
        return view('suku-cadang.form', compact('sukuCadang'));
    }

    /** Edit di sini juga dipakai untuk restok (menambah stok manual). */
    public function update(SukuCadangRequest $request, SukuCadang $sukuCadang): RedirectResponse
    {
        $sukuCadang->update($request->validated());

        return redirect()->route('suku-cadang.index')->with('success', "Suku cadang {$sukuCadang->kode} berhasil diperbarui.");
    }

    /** Ditolak FK fk_dsc_suku_cadang (1451) bila pernah dipakai servis. */
    public function destroy(SukuCadang $sukuCadang): RedirectResponse
    {
        $sukuCadang->delete();

        return redirect()->route('suku-cadang.index')->with('success', "Suku cadang {$sukuCadang->kode} berhasil dihapus.");
    }
}
