<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreKunjunganRequest;
use App\Models\BookingKunjungan;
use App\Models\Penenun;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

class KunjunganController extends Controller
{
    public function create(Penenun $penenun): View
    {
        abort_unless($penenun->menerimaBooking(), 404);

        return view('publik.kunjungan.create', [
            'penenun' => $penenun,
            'tanggalTerakhir' => StoreKunjunganRequest::tanggalTerakhir(),
        ]);
    }

    public function store(StoreKunjunganRequest $request, Penenun $penenun): RedirectResponse
    {
        $booking = $penenun->bookingKunjungan()->create([
            ...$request->safe()->except(StoreKunjunganRequest::KOLOM_JEBAKAN),
            'status' => 'menunggu',
        ]);

        // Tautan bertanda tangan dan berbatas waktu, supaya ringkasan booking
        // (nama dan nomor WhatsApp) tidak bisa dibuka orang lain dengan menebak id.
        return redirect()->to(URL::temporarySignedRoute(
            'kunjungan.terima-kasih',
            now()->addHours(2),
            ['booking' => $booking],
        ));
    }

    public function terimaKasih(BookingKunjungan $booking): View
    {
        return view('publik.kunjungan.terima-kasih', ['booking' => $booking->load('penenun')]);
    }
}
