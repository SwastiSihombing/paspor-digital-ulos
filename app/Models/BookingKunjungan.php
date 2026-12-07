<?php

namespace App\Models;

use Database\Factories\BookingKunjunganFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingKunjungan extends Model
{
    /** @use HasFactory<BookingKunjunganFactory> */
    use HasFactory;

    /** @var array<string, string> */
    public const DAFTAR_STATUS = [
        'menunggu' => 'Menunggu',
        'dikonfirmasi' => 'Dikonfirmasi',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    /** @var array<string, string> */
    public const DAFTAR_KEGIATAN = [
        'lihat_proses' => 'Melihat proses menenun',
        'kelas_tenun' => 'Kelas menenun',
    ];

    /**
     * Status asal => status tujuan yang diizinkan. Selesai dan dibatalkan
     * adalah status akhir, jadi tidak bisa diubah lagi.
     *
     * @var array<string, list<string>>
     */
    public const TRANSISI_STATUS = [
        'menunggu' => ['dikonfirmasi', 'dibatalkan'],
        'dikonfirmasi' => ['selesai', 'dibatalkan'],
    ];

    protected $table = 'booking_kunjungan';

    protected $fillable = [
        'penenun_id',
        'nama_pengunjung',
        'no_whatsapp',
        'tanggal_kunjungan',
        'jumlah_orang',
        'jenis_kegiatan',
        'catatan',
        'status',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_kunjungan' => 'date',
            'jumlah_orang' => 'integer',
        ];
    }

    public function penenun(): BelongsTo
    {
        return $this->belongsTo(Penenun::class, 'penenun_id');
    }

    public function bisaBerubahMenjadi(string $statusTujuan): bool
    {
        return $this->alasanTidakBisaBerubahMenjadi($statusTujuan) === null;
    }

    /**
     * Null berarti perubahan status diizinkan.
     *
     * Booking yang tanggalnya sudah lewat tidak dibatalkan otomatis dan masih
     * boleh ditandai selesai atau dibatalkan, tapi tidak boleh dikonfirmasi.
     */
    public function alasanTidakBisaBerubahMenjadi(string $statusTujuan): ?string
    {
        if (! in_array($statusTujuan, self::TRANSISI_STATUS[$this->status] ?? [], true)) {
            $asal = strtolower(self::DAFTAR_STATUS[$this->status]);
            $tujuan = strtolower(self::DAFTAR_STATUS[$statusTujuan]);

            return "Booking berstatus {$asal} tidak bisa diubah menjadi {$tujuan}.";
        }

        if ($statusTujuan === 'dikonfirmasi' && $this->sudahLewat()) {
            return 'Booking yang tanggal kunjungannya sudah lewat tidak bisa dikonfirmasi.';
        }

        return null;
    }

    /**
     * Kunjungan hari ini belum dianggap lewat.
     */
    public function sudahLewat(): bool
    {
        return $this->tanggal_kunjungan->isBefore(today());
    }

    /**
     * Tautan wa.me ke pengunjung dengan pesan pembuka yang sudah terisi.
     * Nomor berawalan 0 diubah ke format 62 karena wa.me butuh kode negara.
     */
    public function tautanWhatsapp(): string
    {
        $nomor = preg_replace('/\D/', '', $this->no_whatsapp);

        if (str_starts_with($nomor, '0')) {
            $nomor = '62'.substr($nomor, 1);
        }

        $pesan = "Halo {$this->nama_pengunjung}, kami dari Paspor Digital Ulos ingin menindaklanjuti booking kunjungan Anda "
            ."ke penenun {$this->penenun->nama} pada {$this->tanggal_kunjungan->translatedFormat('l, d F Y')}.";

        return 'https://wa.me/'.$nomor.'?text='.rawurlencode($pesan);
    }
}
