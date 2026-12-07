<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreKunjunganRequest;
use App\Models\BookingKunjungan;
use App\Models\Penenun;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class KunjunganController extends Controller
{
    public function create(Penenun $penenun): View
    {
        abort_unless($penenun->menerimaBooking(), 404);

        $tanggalTerakhir = StoreKunjunganRequest::tanggalTerakhir();

        return view('publik.kunjungan.create', [
            'penenun' => $penenun,
            'tanggalTerakhir' => $tanggalTerakhir,
            'tanggalTerisi' => BookingKunjungan::daftarTanggalTerisi($penenun->id, today()->addDay(), $tanggalTerakhir),
        ]);
    }

    /**
     * Satu penenun hanya boleh punya satu booking aktif per tanggal.
     *
     * Validasi form sudah memeriksanya, tetapi dua kiriman yang datang bersamaan
     * bisa sama-sama lolos validasi. Karena itu baris penenun dikunci di dalam
     * transaksi: kiriman kedua menunggu sampai kiriman pertama tersimpan, lalu
     * memeriksa ulang dan ditolak bila tanggalnya sudah terisi.
     */
    public function store(StoreKunjunganRequest $request, Penenun $penenun): RedirectResponse
    {
        $tanggal = $request->validated('tanggal_kunjungan');

        $booking = DB::transaction(function () use ($request, $penenun, $tanggal): BookingKunjungan {
            Penenun::whereKey($penenun->id)->lockForUpdate()->first();

            if (BookingKunjungan::tanggalSudahTerisi($penenun->id, $tanggal)) {
                throw ValidationException::withMessages([
                    'tanggal_kunjungan' => StoreKunjunganRequest::pesanTanggalTerisi($tanggal),
                ]);
            }

            return $penenun->bookingKunjungan()->create([
                ...$request->safe()->except(StoreKunjunganRequest::KOLOM_JEBAKAN),
                'status' => 'menunggu',
            ]);
        }, 3);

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
