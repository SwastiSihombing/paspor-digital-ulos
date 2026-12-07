<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BookingKunjungan;
use App\Models\Penenun;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookingKunjunganController extends Controller
{
    /**
     * Kunjungan yang akan datang tampil lebih dulu, mulai dari yang paling dekat.
     * Kunjungan yang sudah lewat tampil sesudahnya, mulai dari yang paling baru.
     */
    public function index(Request $request): View
    {
        $filter = $request->validate([
            'status' => ['nullable', Rule::in(array_keys(BookingKunjungan::DAFTAR_STATUS))],
            'penenun' => ['nullable', 'integer', Rule::exists('penenun', 'id')],
        ]);

        $hariIni = today()->toDateString();

        $daftarBooking = BookingKunjungan::query()
            ->with('penenun')
            ->when($filter['status'] ?? null, fn (Builder $query, string $status) => $query->where('status', $status))
            ->when($filter['penenun'] ?? null, fn (Builder $query, int $penenunId) => $query->where('penenun_id', $penenunId))
            ->orderByRaw('CASE WHEN tanggal_kunjungan >= ? THEN 0 ELSE 1 END', [$hariIni])
            ->orderByRaw('CASE WHEN tanggal_kunjungan >= ? THEN tanggal_kunjungan END ASC', [$hariIni])
            ->orderByDesc('tanggal_kunjungan')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.booking.index', [
            'daftarBooking' => $daftarBooking,
            'pilihanPenenun' => Penenun::orderBy('nama')->pluck('nama', 'id'),
            'status' => $filter['status'] ?? '',
            'penenun' => (string) ($filter['penenun'] ?? ''),
        ]);
    }

    public function konfirmasi(BookingKunjungan $booking): RedirectResponse
    {
        return $this->ubahStatus($booking, 'dikonfirmasi', 'Booking berhasil dikonfirmasi.');
    }

    public function selesai(BookingKunjungan $booking): RedirectResponse
    {
        return $this->ubahStatus($booking, 'selesai', 'Booking ditandai selesai.');
    }

    public function batalkan(BookingKunjungan $booking): RedirectResponse
    {
        return $this->ubahStatus($booking, 'dibatalkan', 'Booking berhasil dibatalkan.');
    }

    private function ubahStatus(BookingKunjungan $booking, string $statusTujuan, string $pesanSukses): RedirectResponse
    {
        $alasan = $booking->alasanTidakBisaBerubahMenjadi($statusTujuan);

        if ($alasan !== null) {
            return back()->with('gagal', $alasan);
        }

        $booking->update(['status' => $statusTujuan]);

        return back()->with('sukses', $pesanSukses);
    }
}
