<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JadwalAcara extends Model
{
    protected $table = 'jadwal_acara';

    protected $fillable = [
        'pemesanan_id',
        'tanggal_acara',
        'jam_mulai',
        'jam_selesai',
        'penanggung_jawab',
        'tim_kru',
        'status_jadwal',
        'catatan_teknis',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_acara' => 'date',
        ];
    }

    public function pemesanan(): BelongsTo
    {
        return $this->belongsTo(Pemesanan::class, 'pemesanan_id');
    }
}
