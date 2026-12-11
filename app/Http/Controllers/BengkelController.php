<?php

namespace App\Http\Controllers;

use App\Http\Requests\BengkelRequest;
use App\Models\Bengkel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** CRUD master bengkel (khusus admin). */
class BengkelController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));

        // withSum: SUM(servis.total_biaya) per bengkel lewat subquery terparameter
        $bengkel = Bengkel::withCount('servis')
            ->withSum('servis', 'total_biaya')
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('nama', 'like', "%{$q}%")
                  ->orWhere('alamat', 'like', "%{$q}%")
                  ->orWhere('kota', 'like', "%{$q}%");
            }))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('bengkel.index', compact('bengkel', 'q'));
    }

    public function create(): View
    {
        return view('bengkel.form', ['bengkel' => new Bengkel(['kota' => 'Bandar Lampung'])]);
    }

    public function store(BengkelRequest $request): RedirectResponse
    {
        $b = Bengkel::create($request->validated());

        return redirect()->route('bengkel.index')->with('success', "Bengkel {$b->nama} berhasil ditambahkan.");
    }

    public function edit(Bengkel $bengkel): View
    {
        return view('bengkel.form', compact('bengkel'));
    }

    public function update(BengkelRequest $request, Bengkel $bengkel): RedirectResponse
    {
        $bengkel->update($request->validated());

        return redirect()->route('bengkel.index')->with('success', "Bengkel {$bengkel->nama} berhasil diperbarui.");
    }

    /** Ditolak FK (1451) bila bengkel sudah dipakai transaksi servis. */
    public function destroy(Bengkel $bengkel): RedirectResponse
    {
        $bengkel->delete();

        return redirect()->route('bengkel.index')->with('success', "Bengkel {$bengkel->nama} berhasil dihapus.");
    }
}
