<?php

namespace App\Http\Controllers;

use App\Http\Requests\SopirRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Kelola akun sopir (pengganti registrasi publik — AB-03).
 * Role selalu di-set 'sopir' di sini, tidak pernah dari input form.
 */
class SopirController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));

        $sopir = User::sopir()
            ->withCount(['kendaraan', 'servisDicatat'])
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%");
            }))
            ->when($request->filled('aktif'), fn ($query) => $query->where('aktif', $request->query('aktif') === '1'))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('sopir.index', compact('sopir', 'q'));
    }

    public function create(): View
    {
        return view('sopir.form', ['sopir' => new User(['aktif' => true])]);
    }

    public function store(SopirRequest $request): RedirectResponse
    {
        $sopir = new User($request->validated());   // password di-hash oleh cast 'hashed'
        $sopir->role = User::ROLE_SOPIR;            // di-set eksplisit, bukan mass assignment
        $sopir->email_verified_at = now();
        $sopir->save();

        return redirect()->route('sopir.index')->with('success', "Akun sopir {$sopir->name} berhasil dibuat.");
    }

    public function edit(User $sopir): View
    {
        $this->pastikanSopir($sopir);

        return view('sopir.form', compact('sopir'));
    }

    public function update(SopirRequest $request, User $sopir): RedirectResponse
    {
        $this->pastikanSopir($sopir);

        $data = $request->validated();
        if (empty($data['password'])) {
            unset($data['password']);   // kosong = password tidak diganti
        }
        $sopir->update($data);

        return redirect()->route('sopir.index')->with('success', "Akun sopir {$sopir->name} berhasil diperbarui.");
    }

    /**
     * Hapus akun sopir.
     *  - kendaraan yang dipegang → sopir_id otomatis NULL (ON DELETE SET NULL)
     *  - bila pernah mencatat servis → ditolak FK fk_servis_pencatat (1451)
     */
    public function destroy(User $sopir): RedirectResponse
    {
        $this->pastikanSopir($sopir);
        $sopir->delete();

        return redirect()->route('sopir.index')->with('success', "Akun sopir {$sopir->name} berhasil dihapus.");
    }

    /** Route ini hanya untuk akun sopir; akun admin tidak boleh diubah dari sini. */
    private function pastikanSopir(User $user): void
    {
        abort_unless($user->isSopir(), 404);
    }
}
