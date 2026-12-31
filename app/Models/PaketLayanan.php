<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaketLayanan extends Model
{
    protected $table = 'paket_layanan';

    protected $fillable = [
        'kode_paket',
        'nama_paket',
        'harga',
        'durasi',
        'jumlah_kru',
        'cakupan_layanan',
    ];

    public function pemesanan(): HasMany
    {
        return $this->hasMany(Pemesanan::class, 'paket_layanan_id');
    }
}
