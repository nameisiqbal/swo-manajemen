<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RencanaPromosi extends Model
{
    protected $table = 'rencana_promosi';

    protected $fillable = [
        'judul_konten',
        'platform',
        'tanggal_publikasi',
        'status_konten',
        'deskripsi',
        'tautan_media',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_publikasi' => 'date',
        ];
    }
}
