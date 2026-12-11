<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi form transaksi servis (header + detail dinamis).
 *  jasa[]  : 1..N baris  {jenis_servis_id, biaya_jasa}
 *  part[]  : 0..N baris  {suku_cadang_id, qty}
 * Kecukupan stok TIDAK dicek di sini: dicek oleh trigger
 * trg_dsc_before_insert agar aman walau ada transaksi bersamaan.
 */
class ServisRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;   // hak akses per kendaraan dicek Policy di controller
    }

    /** Buang baris kosong dari form dinamis sebelum divalidasi */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'jasa' => array_values(array_filter((array) $this->jasa, fn ($b) => ! empty($b['jenis_servis_id']))),
            'part' => array_values(array_filter((array) $this->part, fn ($b) => ! empty($b['suku_cadang_id']))),
        ]);
    }

    public function rules(): array
    {
        return [
            'kendaraan_id' => ['required', 'integer', 'exists:kendaraan,id'],
            'bengkel_id' => ['required', 'integer', 'exists:bengkel,id'],
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'km_servis' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'catatan' => ['nullable', 'string', 'max:1000'],

            'jasa' => ['required', 'array', 'min:1'],
            'jasa.*.jenis_servis_id' => ['required', 'integer', 'distinct', 'exists:jenis_servis,id'],
            'jasa.*.biaya_jasa' => ['required', 'numeric', 'min:0', 'max:9999999999'],

            'part' => ['array'],
            'part.*.suku_cadang_id' => ['required', 'integer', 'distinct', 'exists:suku_cadang,id'],
            'part.*.qty' => ['required', 'integer', 'min:1', 'max:9999'],
        ];
    }

    public function messages(): array
    {
        return [
            'jasa.required' => 'Pilih minimal satu jenis pekerjaan servis.',
            'jasa.min' => 'Pilih minimal satu jenis pekerjaan servis.',
            'tanggal.before_or_equal' => 'Tanggal servis tidak boleh di masa depan.',
            'jasa.*.biaya_jasa.min' => 'Biaya jasa tidak boleh negatif.',
            'part.*.qty.min' => 'Jumlah suku cadang minimal 1.',
        ];
    }
}
