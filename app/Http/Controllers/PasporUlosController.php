<?php

namespace App\Http\Controllers;

use App\Models\Ulos;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PasporUlosController extends Controller
{
    /**
     * Halaman yang terbuka saat QR pada ulos dipindai.
     *
     * Paspor draft belum boleh dilihat publik, jadi dianggap tidak ada.
     * Paspor yang dicabut tetap tampil agar pemindai tahu paspornya tidak berlaku.
     */
    public function __invoke(Request $request, Ulos $ulos): View
    {
        $ulos->load([
            'jenisUlos',
            'penenun',
            'fotoProses' => fn ($query) => $query->orderBy('id'),
        ]);

        $statusPublik = $ulos->statusPublik();
        abort_if($statusPublik === 'draft', 404);

        $ulos->logScan()->create([
            // IP tidak disimpan mentah; HMAC dengan APP_KEY supaya tidak bisa ditebak balik.
            'ip_hash' => hash_hmac('sha256', (string) $request->ip(), config('app.key')),
            'user_agent' => Str::limit((string) $request->userAgent(), 255, ''),
        ]);

        return view('paspor.show', ['ulos' => $ulos, 'statusPublik' => $statusPublik]);
    }
}
