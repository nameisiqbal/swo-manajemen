<?php

namespace Database\Seeders;

use App\Models\PaketLayanan;
use Illuminate\Database\Seeder;

class PaketLayananSeeder extends Seeder
{
    public function run(): void
    {
        $paketList = [
            [
                'kode_paket' => 'PKT-001',
                'nama_paket' => 'Paket Intimate Wedding',
                'harga' => 15000000,
                'durasi' => '6 Jam',
                'jumlah_kru' => '5 Kru',
                'cakupan_layanan' => 'Perencanaan konsep, MC acara, koordinator hari-H, dekorasi akad minimalis, dan dokumentasi foto standar.',
            ],
            [
                'kode_paket' => 'PKT-002',
                'nama_paket' => 'Paket Silver Wedding',
                'harga' => 25000000,
                'durasi' => '8 Jam',
                'jumlah_kru' => '8 Kru',
                'cakupan_layanan' => 'Perencanaan acara lengkap, MC akad & resepsi, dekorasi pelaminan standar, tata rias pengantin, dokumentasi foto & video.',
            ],
            [
                'kode_paket' => 'PKT-003',
                'nama_paket' => 'Paket Gold Wedding',
                'harga' => 40000000,
                'durasi' => '10 Jam',
                'jumlah_kru' => '12 Kru',
                'cakupan_layanan' => 'Full wedding organizer, MC profesional, dekorasi pelaminan eksklusif, busana & rias pengantin + keluarga, live music akustik, foto & cinematic video.',
            ],
        ];

        foreach ($paketList as $paket) {
            PaketLayanan::updateOrCreate(
                ['kode_paket' => $paket['kode_paket']],
                $paket
            );
        }
    }
}
