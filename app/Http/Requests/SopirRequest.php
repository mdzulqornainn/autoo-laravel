<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

/**
 * Validasi akun sopir (dibuat/diubah oleh admin).
 * Password wajib saat tambah, opsional saat edit (kosong = tidak diganti).
 * Keunikan email dijaga UNIQUE di database.
 */
class SopirRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => strtolower(trim((string) $this->email)),
            'aktif' => $this->boolean('aktif'),
        ]);
    }

    public function rules(): array
    {
        $tambah = $this->isMethod('POST');

        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'no_hp' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'aktif' => ['boolean'],
            'password' => [$tambah ? 'required' : 'nullable', 'confirmed', Password::min(8)],
        ];
    }
}
