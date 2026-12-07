<?php

namespace Database\Seeders;

use App\Models\BookingKunjungan;
use App\Models\Penenun;
use Illuminate\Database\Seeder;

class BookingKunjunganSeeder extends Seeder
{
    /**
     * Lima booking contoh dengan nama pengunjung dan nomor WhatsApp fiktif.
     * Tanggal dihitung dari hari ini supaya contoh selalu terlihat realistis.
     */
    public function run(): void
    {
        $penenun = Penenun::where('status_verifikasi', 'terverifikasi')
            ->where('terima_kunjungan', true)
            ->orderBy('id')
            ->pluck('id')
            ->values();

        // [nama, selisih hari dari hari ini, jumlah orang, kegiatan, status, catatan]
        $daftarBooking = [
            ['Pengunjung Contoh A', 3, 2, 'lihat_proses', 'menunggu', 'Ingin melihat proses pewarnaan benang.'],
            ['Pengunjung Contoh B', 5, 6, 'kelas_tenun', 'menunggu', null],
            ['Pengunjung Contoh C', 10, 4, 'lihat_proses', 'dikonfirmasi', 'Datang bersama keluarga.'],
            ['Pengunjung Contoh D', -7, 3, 'kelas_tenun', 'selesai', null],
            ['Pengunjung Contoh E', -2, 1, 'lihat_proses', 'dibatalkan', 'Batal karena cuaca.'],
        ];

        foreach ($daftarBooking as $index => [$nama, $selisihHari, $jumlah, $kegiatan, $status, $catatan]) {
            BookingKunjungan::create([
                'penenun_id' => $penenun[$index % $penenun->count()],
                'nama_pengunjung' => $nama,
                'no_whatsapp' => sprintf('62000000010%d', $index + 1),
                'tanggal_kunjungan' => today()->addDays($selisihHari),
                'jumlah_orang' => $jumlah,
                'jenis_kegiatan' => $kegiatan,
                'catatan' => $catatan,
                'status' => $status,
            ]);
        }
    }
}
