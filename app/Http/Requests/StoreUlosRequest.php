<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Exists;

class StoreUlosRequest extends FormRequest
{
    /**
     * Hak akses sudah diperiksa middleware auth dan role pada route.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Kode paspor dan status paspor sengaja tidak ada di sini. Kode dibuat
     * otomatis, sedangkan status hanya diubah lewat aksi Terbitkan dan Cabut.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'penenun_id' => ['required', 'integer', $this->aturanPenenun()],
            'jenis_ulos_id' => ['required', 'integer', Rule::exists('jenis_ulos', 'id')],
            'bahan' => ['nullable', 'string', 'max:255'],
            'ukuran' => ['nullable', 'string', 'max:255'],
            'warna' => ['nullable', 'string', 'max:255'],
            'lama_pengerjaan_hari' => ['nullable', 'integer', 'min:1', 'max:3650'],
            'tanggal_selesai' => ['nullable', 'date', 'before_or_equal:today'],
            'harga' => ['nullable', 'integer', 'min:0', 'max:1000000000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'penenun_id.exists' => 'Pilih penenun yang sudah terverifikasi.',
            'tanggal_selesai.before_or_equal' => 'Tanggal selesai tidak boleh melewati hari ini.',
        ];
    }

    protected function aturanPenenun(): Exists
    {
        return Rule::exists('penenun', 'id')->where('status_verifikasi', 'terverifikasi');
    }
}
