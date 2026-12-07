<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BookingKunjungan;
use App\Models\JenisUlos;
use App\Models\Penenun;
use App\Models\Ulos;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'penenunTerverifikasi' => Penenun::where('status_verifikasi', 'terverifikasi')->count(),
            'penenunMenunggu' => Penenun::where('status_verifikasi', 'menunggu')->count(),
            'jumlahJenisUlos' => JenisUlos::count(),
            'jumlahUlos' => Ulos::count(),
            'bookingMenunggu' => BookingKunjungan::where('status', 'menunggu')->count(),
        ]);
    }
}
