<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreJenisUlosRequest extends FormRequest
{
    /**
     * Hak akses sudah diperiksa middleware auth dan role pada route.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'makna' => ['required', 'string', 'max:5000'],
            'penggunaan_adat' => ['nullable', 'string', 'max:5000'],
            'asal_daerah' => ['nullable', 'string', 'max:255'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'sumber_referensi' => ['nullable', 'string', 'max:5000'],
        ];
    }
}
