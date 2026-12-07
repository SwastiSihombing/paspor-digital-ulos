<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CekPasporController extends Controller
{
    /**
     * Tanpa parameter "kode" menampilkan form. Dengan parameter, kode
     * dinormalkan lalu diarahkan ke halaman paspor.
     */
    public function __invoke(Request $request): View|RedirectResponse
    {
        if (! $request->has('kode')) {
            return view('publik.cek');
        }

        $kode = self::normalkanKode((string) $request->query('kode'));

        if ($kode === '' || ! preg_match('/^[A-Z0-9-]{3,40}$/', $kode)) {
            throw ValidationException::withMessages([
                'kode' => $kode === ''
                    ? 'Masukkan kode paspor yang tertera di label ulos.'
                    : 'Kode paspor hanya berisi huruf, angka, dan tanda hubung. Contoh: PDU-2026-0001.',
            ])->redirectTo(route('cek'));
        }

        return redirect()->route('paspor.show', ['ulos' => $kode]);
    }

    /**
     * Membuat kode yang diketik bebas menjadi format baku:
     * " pdu 2026 0001 " atau "PDU20260001" menjadi "PDU-2026-0001".
     * Bila yang ditempel adalah tautan paspor, kodenya diambil dari akhir tautan.
     */
    public static function normalkanKode(string $masukan): string
    {
        $kode = trim($masukan);

        if (str_contains($kode, '/')) {
            $kode = Str::afterLast(Str::before($kode, '?'), '/');
        }

        $kode = Str::upper(preg_replace('/\s+/u', '', $kode));

        if (preg_match('/^PDU-?(\d{4})-?(\d{4,})$/', $kode, $bagian)) {
            return "PDU-{$bagian[1]}-{$bagian[2]}";
        }

        return $kode;
    }
}
