<?php

namespace App\Http\Controllers;

use App\Models\LogAudit;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Penampil log audit (read-only). Isi tabel log_audit ditulis oleh
 * trigger database, bukan oleh aplikasi; tidak ada route untuk mengubah
 * atau menghapus log (AB-31).
 */
class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'aksi' => ['nullable', Rule::in(['INSERT', 'UPDATE', 'DELETE'])],
            'id_data' => ['nullable', 'integer', 'min:1'],
        ]);

        $log = LogAudit::query()
            ->when($request->filled('aksi'), fn ($q) => $q->where('aksi', $request->query('aksi')))
            ->when($request->filled('id_data'), fn ($q) => $q->where('id_data', $request->integer('id_data')))
            ->when($request->filled('dari'), fn ($q) => $q->whereDate('waktu', '>=', $request->query('dari')))
            ->orderByDesc('waktu')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        // Jumlah per aksi (COUNT + GROUP BY) untuk ringkasan di atas tabel
        $rekap = LogAudit::selectRaw('aksi, COUNT(*) AS jumlah')->groupBy('aksi')->pluck('jumlah', 'aksi');

        return view('audit.index', compact('log', 'rekap'));
    }
}
