<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\JenisUlos;
use App\Models\Penenun;
use App\Models\Ulos;
use Illuminate\View\View;

class BerandaController extends Controller
{
    public function __invoke(): View
    {
        return view('publik.beranda', [
            'daftarPenenun' => Penenun::terverifikasi()
                ->latest('tanggal_verifikasi')
                ->latest('id')
                ->take(3)
                ->get(),
            'daftarMotif' => JenisUlos::orderBy('nama')->take(4)->get(),
            'jumlahPenenun' => Penenun::terverifikasi()->count(),
            'jumlahUlos' => Ulos::terverifikasiPublik()->count(),
            'jumlahMotif' => JenisUlos::count(),
        ]);
    }
}
