<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogScan extends Model
{
    /** Tabel log_scan hanya punya created_at. */
    public const UPDATED_AT = null;

    protected $table = 'log_scan';

    protected $fillable = [
        'ulos_id',
        'ip_hash',
        'user_agent',
    ];

    public function ulos(): BelongsTo
    {
        return $this->belongsTo(Ulos::class, 'ulos_id');
    }
}
