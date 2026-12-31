<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pemesanan extends Model
{
    protected $table = 'pemesanan';

    protected $fillable = [
        'kode_pemesanan',
        'paket_layanan_id',
        'nama_klien',
        'no_telepon',
        'tanggal_acara',
        'lokasi_acara',
        'harga_paket',
        'biaya_transport',
        'total_tagihan',
        'nominal_dp',
        'sisa_tagihan',
        'status_pembayaran',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_acara' => 'date',
        ];
    }

    public function paketLayanan(): BelongsTo
    {
        return $this->belongsTo(PaketLayanan::class, 'paket_layanan_id');
    }

    public function jadwalAcara(): HasOne
    {
        return $this->hasOne(JadwalAcara::class, 'pemesanan_id');
    }
}
