<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class antrian extends Model
{
     protected $fillable = [
        'user_id',
        'dokter_id',
        'tanggal_kunjungan',
        'nomor_antrian',
        'keluhan',
        'status'
    ];

    protected $casts = [
        'tanggal_kunjungan' => 'date'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function dokter(): BelongsTo
    {
        return $this->belongsTo(Dokter::class);
    }

    /* ===== Helper ===== */

    public function canCancel(): bool
    {
        return $this->status === 'WAITING';
    }
}
