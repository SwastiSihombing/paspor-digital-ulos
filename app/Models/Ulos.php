<?php

namespace App\Models;

use Database\Factories\UlosFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ulos extends Model
{
    /** @use HasFactory<UlosFactory> */
    use HasFactory;

    protected $table = 'ulos';

    protected $fillable = [
        'kode_paspor',
        'penenun_id',
        'jenis_ulos_id',
        'bahan',
        'ukuran',
        'warna',
        'lama_pengerjaan_hari',
        'tanggal_selesai',
        'harga',
        'status_paspor',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'lama_pengerjaan_hari' => 'integer',
            'tanggal_selesai' => 'date',
            'harga' => 'integer',
        ];
    }

    public function penenun(): BelongsTo
    {
        return $this->belongsTo(Penenun::class, 'penenun_id');
    }

    public function jenisUlos(): BelongsTo
    {
        return $this->belongsTo(JenisUlos::class, 'jenis_ulos_id');
    }

    public function fotoProses(): HasMany
    {
        return $this->hasMany(FotoProses::class, 'ulos_id');
    }

    public function logScan(): HasMany
    {
        return $this->hasMany(LogScan::class, 'ulos_id');
    }
}
