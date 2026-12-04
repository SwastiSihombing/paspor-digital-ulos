<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingKunjungan extends Model
{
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
}
