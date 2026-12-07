<?php

namespace App\Models;

use Database\Factories\JenisUlosFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class JenisUlos extends Model
{
    /** @use HasFactory<JenisUlosFactory> */
    use HasFactory;

    protected $table = 'jenis_ulos';

    protected $fillable = [
        'nama',
        'makna',
        'penggunaan_adat',
        'asal_daerah',
        'foto',
        'sumber_referensi',
    ];

    /**
     * Foto diisi dan berkasnya masih ada di storage. Lihat FotoProses::berkasAda().
     */
    public function fotoAda(): bool
    {
        return once(fn () => filled($this->foto) && Storage::disk('public')->exists($this->foto));
    }

    public function ulos(): HasMany
    {
        return $this->hasMany(Ulos::class, 'jenis_ulos_id');
    }
}
