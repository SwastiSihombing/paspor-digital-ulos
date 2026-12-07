<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Penenun;
use Illuminate\View\View;

class PenenunController extends Controller
{
    public function index(): View
    {
        return view('publik.penenun.index', [
            'daftarPenenun' => Penenun::terverifikasi()
                ->withCount(['ulos' => fn ($query) => $query->where('status_paspor', 'terverifikasi')])
                ->orderBy('nama')
                ->paginate(12),
        ]);
    }

    /**
     * Penenun yang belum atau tidak lagi terverifikasi dianggap tidak ada.
     */
    public function show(Penenun $penenun): View
    {
        abort_unless($penenun->status_verifikasi === 'terverifikasi', 404);

        return view('publik.penenun.show', [
            'penenun' => $penenun,
            'daftarUlos' => $penenun->ulos()
                ->where('status_paspor', 'terverifikasi')
                ->with(['jenisUlos', 'fotoProses'])
                ->latest('tanggal_selesai')
                ->latest('id')
                ->get(),
        ]);
    }
}
