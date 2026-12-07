<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\JenisUlos;
use Illuminate\View\View;

class MotifController extends Controller
{
    public function index(): View
    {
        return view('publik.motif.index', [
            'daftarMotif' => JenisUlos::withCount(['ulos' => fn ($query) => $query->terverifikasiPublik()])
                ->orderBy('nama')
                ->get(),
        ]);
    }

    public function show(JenisUlos $jenisUlos): View
    {
        return view('publik.motif.show', [
            'motif' => $jenisUlos,
            'daftarUlos' => $jenisUlos->ulos()
                ->terverifikasiPublik()
                ->with(['penenun', 'jenisUlos', 'fotoProses'])
                ->latest('id')
                ->take(6)
                ->get(),
        ]);
    }
}
