<?php

namespace Database\Seeders;

use App\Models\JadwalAcara;
use App\Models\Pemesanan;
use Illuminate\Database\Seeder;

class JadwalAcaraSeeder extends Seeder
{
    public function run(): void
    {
        $pms1 = Pemesanan::where('kode_pemesanan', 'PMS-001')->first();
        $pms2 = Pemesanan::where('kode_pemesanan', 'PMS-002')->first();
        $pms3 = Pemesanan::where('kode_pemesanan', 'PMS-003')->first();

        $jadwalList = [
            [
                'pemesanan_id' => $pms1?->id,
                'tanggal_acara' => $pms1?->tanggal_acara ?? '2027-01-16',
                'jam_mulai' => '07:00:00',
                'jam_selesai' => '15:00:00',
                'penanggung_jawab' => 'Ibu Suci',
                'tim_kru' => 'Raka (MC), Dinda (MUA), Tim Dekorasi A, Studio Foto Subang',
                'status_jadwal' => 'Terjadwal',
                'catatan_teknis' => 'Loading dekorasi H-1 pukul 19.00 WIB di Gedung Serbaguna Subang.',
            ],
            [
                'pemesanan_id' => $pms2?->id,
                'tanggal_acara' => $pms2?->tanggal_acara ?? '2027-02-07',
                'jam_mulai' => '08:00:00',
                'jam_selesai' => '16:00:00',
                'penanggung_jawab' => 'Kang Reza',
                'tim_kru' => 'Fajar (MC), Nisa (MUA), Tim Dekorasi B, Dokumentasi Video',
                'status_jadwal' => 'Terjadwal',
                'catatan_teknis' => 'Pastikan tambahan 50 kursi tamu sudah disiapkan pihak hotel.',
            ],
            [
                'pemesanan_id' => $pms3?->id,
                'tanggal_acara' => $pms3?->tanggal_acara ?? '2026-12-12',
                'jam_mulai' => '06:30:00',
                'jam_selesai' => '17:00:00',
                'penanggung_jawab' => 'Ibu Suci',
                'tim_kru' => 'Raka (MC), Tim MUA Utama, Tim Dekorasi VIP, Live Music Akustik',
                'status_jadwal' => 'Selesai',
                'catatan_teknis' => 'Semua rundown akad dan resepsi berjalan tepat waktu.',
            ],
        ];

        foreach ($jadwalList as $data) {
            if ($data['pemesanan_id']) {
                JadwalAcara::updateOrCreate(
                    ['pemesanan_id' => $data['pemesanan_id']],
                    $data
                );
            }
        }
    }
}
