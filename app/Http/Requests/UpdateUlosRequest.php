<?php

namespace App\Http\Requests;

use App\Models\Ulos;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Database\Query\Builder;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Exists;

class UpdateUlosRequest extends StoreUlosRequest
{
    /**
     * Setelah paspor terbit, semua kolom asal-usul ditolak bila dikirim.
     * Hanya harga yang tetap boleh diubah.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $aturan = parent::rules();

        if ($this->ulos()->dataTerkunci()) {
            foreach (Ulos::KOLOM_TERKUNCI as $kolom) {
                $aturan[$kolom] = ['prohibited'];
            }
        }

        return $aturan;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        $pesan = parent::messages();

        foreach (Ulos::KOLOM_TERKUNCI as $kolom) {
            $pesan["{$kolom}.prohibited"] = 'Isian :attribute terkunci karena paspor sudah terbit. Hanya harga yang bisa diubah.';
        }

        return $pesan;
    }

    /**
     * Penenun yang sudah terpasang boleh dipertahankan walau statusnya kini
     * bukan terverifikasi, supaya data ulos draft lain tetap bisa diperbaiki.
     */
    protected function aturanPenenun(): Exists
    {
        $penenunSekarang = $this->ulos()->penenun_id;

        return Rule::exists('penenun', 'id')->where(fn (Builder $query) => $query
            ->where('status_verifikasi', 'terverifikasi')
            ->orWhere('id', $penenunSekarang));
    }

    private function ulos(): Ulos
    {
        return $this->route('ulos');
    }
}
