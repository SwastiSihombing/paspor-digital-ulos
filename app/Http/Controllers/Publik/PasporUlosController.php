<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Ulos;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PasporUlosController extends Controller
{
    /**
     * Halaman yang terbuka saat QR pada ulos dipindai (/ulos/{kode}?src=qr).
     *
     * Paspor draft dianggap tidak ada, sama seperti kode yang tidak terdaftar.
     * Paspor yang dicabut tetap tampil agar pemindai tahu paspornya tidak berlaku.
     */
    public function __invoke(Request $request, Ulos $ulos): View|Response|RedirectResponse
    {
        $ulos->load([
            'jenisUlos',
            'penenun',
            'fotoProses' => fn ($query) => $query->orderBy('id'),
        ]);

        $statusPublik = $ulos->statusPublik();

        if ($statusPublik === 'draft') {
            return self::halamanTidakDitemukan($ulos->kode_paspor);
        }

        if ($request->query('src') === 'qr') {
            $this->catatPindaiQr($request, $ulos);

            // Dialihkan ke alamat tanpa ?src=qr, supaya memuat ulang halaman atau
            // membagikan tautannya tidak terhitung sebagai pindaian baru.
            return redirect()->route('paspor.show', $ulos);
        }

        return view('paspor.show', ['ulos' => $ulos, 'statusPublik' => $statusPublik]);
    }

    /**
     * Dipakai juga oleh route ketika kode paspor tidak ada di database.
     */
    public static function halamanTidakDitemukan(string $kode): Response
    {
        return response()->view('paspor.tidak-ditemukan', ['kode' => $kode], 404);
    }

    /**
     * Hanya pindaian QR dari pengunjung yang dicatat. Admin dan verifikator
     * yang sedang login tidak dihitung, supaya statistik tidak menggelembung
     * saat mereka memeriksa label.
     */
    private function catatPindaiQr(Request $request, Ulos $ulos): void
    {
        if ($request->user()) {
            return;
        }

        $ulos->logScan()->create([
            // IP tidak disimpan mentah: HMAC SHA-256 dengan APP_KEY sehingga tidak bisa ditebak balik.
            'ip_hash' => hash_hmac('sha256', (string) $request->ip(), config('app.key')),
            'user_agent' => Str::limit((string) $request->userAgent(), 255, ''),
        ]);
    }
}
