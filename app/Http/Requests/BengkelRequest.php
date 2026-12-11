<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** Validasi bengkel. Keunikan no_telp dijaga UNIQUE di database. */
class BengkelRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'alamat' => ['required', 'string', 'max:255'],
            'no_telp' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'kota' => ['required', 'string', 'max:60'],
        ];
    }
}
