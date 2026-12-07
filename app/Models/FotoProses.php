<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FotoProses extends Model
{
    /** @var array<string, string> */
    public const DAFTAR_TAHAP = [
        'di_alat_tenun' => 'Di alat tenun',
        'selesai' => 'Selesai ditenun',
    ];

    protected $table = 'foto_proses';

    protected $fillable = [
        'ulos_id',
        'file_path',
        'tahap',
        'keterangan',
    ];

    public function ulos(): BelongsTo
    {
        return $this->belongsTo(Ulos::class, 'ulos_id');
    }
}
