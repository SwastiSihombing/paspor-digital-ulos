<?php

namespace App\Models;

use Database\Factories\PenenunFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Penenun extends Model
{
    /** @use HasFactory<PenenunFactory> */
    use HasFactory;

    /** @var array<string, string> */
    public const DAFTAR_STATUS = [
        'menunggu' => 'Menunggu',
        'terverifikasi' => 'Terverifikasi',
        'ditolak' => 'Ditolak',
    ];

    /**
     * Kolom yang diperiksa saat verifikasi. Bila salah satunya berubah,
     * penenun harus diverifikasi ulang.
     *
     * @var list<string>
     */
    public const KOLOM_IDENTITAS = ['nama', 'desa', 'kecamatan', 'kabupaten', 'no_whatsapp'];

    protected $table = 'penenun';

    protected $fillable = [
        'nama',
        'foto',
        'desa',
        'kecamatan',
        'kabupaten',
        'cerita',
        'no_whatsapp',
        'terima_kunjungan',
        'hari_tersedia',
        'status_verifikasi',
        'diverifikasi_oleh',
        'tanggal_verifikasi',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'terima_kunjungan' => 'boolean',
            'tanggal_verifikasi' => 'date',
        ];
    }

    public function ulos(): HasMany
    {
        return $this->hasMany(Ulos::class, 'penenun_id');
    }

    public function bookingKunjungan(): HasMany
    {
        return $this->hasMany(BookingKunjungan::class, 'penenun_id');
    }

    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }
}
