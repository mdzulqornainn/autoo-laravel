<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** Validasi jenis servis. Keunikan nama dijaga UNIQUE di database. */
class JenisServisRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'interval_hari' => ['required', 'integer', 'min:1', 'max:3650'],
            'biaya_jasa_standar' => ['required', 'numeric', 'min:0', 'max:9999999999'],
        ];
    }
}
