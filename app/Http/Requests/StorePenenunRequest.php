<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StorePenenunRequest extends FormRequest
{
    /**
     * Hak akses sudah diperiksa middleware auth dan role pada route.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        // Checkbox yang tidak dicentang tidak dikirim browser, jadi diisi false.
        $this->merge(['terima_kunjungan' => $this->boolean('terima_kunjungan')]);
    }

    /**
     * Kolom verifikasi sengaja tidak ada di sini. Kolom itu hanya diubah
     * lewat aksi Verifikasi dan Tolak.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'desa' => ['required', 'string', 'max:255'],
            'kecamatan' => ['required', 'string', 'max:255'],
            'kabupaten' => ['required', 'string', 'max:255'],
            'cerita' => ['nullable', 'string', 'max:5000'],
            'no_whatsapp' => ['required', 'string', 'regex:/^62[0-9]{8,13}$/'],
            'terima_kunjungan' => ['required', 'boolean'],
            'hari_tersedia' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'no_whatsapp.regex' => 'Nomor WhatsApp hanya boleh angka, diawali 62, total 10 sampai 15 digit.',
        ];
    }
}
