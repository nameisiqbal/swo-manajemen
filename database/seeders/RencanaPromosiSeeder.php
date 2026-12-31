<?php

namespace Database\Seeders;

use App\Models\RencanaPromosi;
use Illuminate\Database\Seeder;

class RencanaPromosiSeeder extends Seeder
{
    public function run(): void
    {
        $promosiList = [
            [
                'judul_konten' => 'Highlight Pernikahan Rizky & Maya di Pendopo Subang',
                'platform' => 'Instagram',
                'tanggal_publikasi' => '2026-12-18',
                'status_konten' => 'Terbit',
                'deskripsi' => 'Video Reels 60 detik menampilkan momen akad, dekorasi VIP, dan live music akustik.',
                'tautan_media' => 'https://www.instagram.com/',
            ],
            [
                'judul_konten' => 'Tips Memilih Paket Intimate vs Gold Wedding',
                'platform' => 'TikTok',
                'tanggal_publikasi' => '2026-12-26',
                'status_konten' => 'Terjadwal',
                'deskripsi' => 'Konten edukasi singkat untuk calon pengantin baru di area Subang.',
                'tautan_media' => null,
            ],
            [
                'judul_konten' => 'Promo Early Bird Booking Acara Tahun 2027',
                'platform' => 'WhatsApp Status',
                'tanggal_publikasi' => '2027-01-02',
                'status_konten' => 'Draf',
                'deskripsi' => 'Poster diskon khusus untuk pemesanan Paket Silver dan Gold selama bulan Januari.',
                'tautan_media' => null,
            ],
        ];

        foreach ($promosiList as $data) {
            RencanaPromosi::updateOrCreate(
                ['judul_konten' => $data['judul_konten']],
                $data
            );
        }
    }
}
