<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi kendaraan (lapisan aplikasi).
 * Keunikan plat nomor sengaja TIDAK divalidasi di sini: dijaga oleh
 * constraint UNIQUE uq_kendaraan_plat di database, lalu error 1062
 * diterjemahkan menjadi pesan ramah (App\Support\PesanErrorDatabase).
 */
class KendaraanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    /** Normalisasi sebelum validasi: plat jadi huruf besar & spasi tunggal */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'plat_nomor' => strtoupper(preg_replace('/\s+/', ' ', trim((string) $this->plat_nomor))),
        ]);
    }

    public function rules(): array
    {
        return [
            'plat_nomor' => ['required', 'string', 'max:12', 'regex:/^[A-Z]{1,2} \d{1,4}( [A-Z]{1,3})?$/'],
            'merk' => ['required', 'string', 'max:50'],
            'model' => ['required', 'string', 'max:50'],
            'jenis' => ['required', Rule::in(['motor', 'mobil'])],
            'tahun' => ['required', 'integer', 'between:1990,2100'],
            // sopir harus akun ber-role sopir (exists + where → prepared statement)
            'sopir_id' => ['nullable', Rule::exists('users', 'id')->where('role', User::ROLE_SOPIR)],
        ];
    }

    public function messages(): array
    {
        return [
            'plat_nomor.regex' => 'Format plat nomor tidak valid. Contoh: BE 1234 AB.',
        ];
    }
}
