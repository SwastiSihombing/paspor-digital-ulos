<?php

namespace App\Http\Requests;

use App\Models\FotoProses;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreFotoProsesRequest extends FormRequest
{
    /**
     * Hak akses sudah diperiksa middleware auth dan role pada route.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Beberapa foto boleh diunggah sekaligus. Tahap dan keterangan berlaku
     * untuk semua foto dalam satu unggahan.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'foto' => ['required', 'array', 'min:1', 'max:10'],
            'foto.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'tahap' => ['required', Rule::in(array_keys(FotoProses::DAFTAR_TAHAP))],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'foto.max' => 'Maksimal 10 foto dalam satu kali unggah.',
        ];
    }
}
