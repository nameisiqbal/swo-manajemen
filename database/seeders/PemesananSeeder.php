<?php

namespace Database\Seeders;

use App\Models\PaketLayanan;
use App\Models\Pemesanan;
use Illuminate\Database\Seeder;

class PemesananSeeder extends Seeder
{
    public function run(): void
    {
        $paket1 = PaketLayanan::where('kode_paket', 'PKT-001')->first();
        $paket2 = PaketLayanan::where('kode_paket', 'PKT-002')->first();$paket3 = PaketLayanan::where('kode_paket', 'PKT-003')->first();

        $pemesananList = [
            [
                'kode_pemesanan' => 'PMS-001',
                'paket_layanan_id' => $paket1?->id,
                'nama_klien' => 'Andi Pratama & Rina Wijaya',
                'no_telepon' => '081234567890',
                'tanggal_acara' => '2027-01-16',
                'lokasi_acara' => 'Gedung Serbaguna Subang',
                'harga_paket' => $paket1?->harga ?? 15000000,
                'biaya_transport' => 500000,
                'total_tagihan' => ($paket1?->harga ?? 15000000) + 500000,
                'nominal_dp' => 5000000,
                'sisa_tagihan' => (($paket1?->harga ?? 15000000) + 500000) - 5000000,
                'status_pembayaran' => 'DP',
                'catatan' => 'Tema dekorasi putih dan sage green.',
            ],
            [
                'kode_pemesanan' => 'PMS-002',
                'paket_layanan_id' => $paket2?->id,
                'nama_klien' => 'Budi Santoso & Siti Aminah',
                'no_telepon' => '085612345678',
                'tanggal_acara' => '2027-02-07',
                'lokasi_acara' => 'Hotel Grant Subang',
                'harga_paket' => $paket2?->harga ?? 25000000,
                'biaya_transport' => 0,
                'total_tagihan' => $paket2?->harga ?? 25000000,
                'nominal_dp' => 0,
                'sisa_tagihan' => $paket2?->harga ?? 25000000,
                'status_pembayaran' => 'Belum Bayar',
                'catatan' => 'Minta tambahan kursi tamu 50 unit.',
            ],
            [
                'kode_pemesanan' => 'PMS-003',
                'paket_layanan_id' => $paket3?->id,
                'nama_klien' => 'Rizky Hidayat & Maya Putri',
                'no_telepon' => '087898765432',
                'tanggal_acara' => '2026-12-12',
                'lokasi_acara' => 'Pendopo Kabupaten Subang',
                'harga_paket' => $paket3?->harga ?? 40000000,
                'biaya_transport' => 1000000,
                'total_tagihan' => ($paket3?->harga ?? 40000000) + 1000000,
                'nominal_dp' => ($paket3?->harga ?? 40000000) + 1000000,
                'sisa_tagihan' => 0,
                'status_pembayaran' => 'Lunas',
                'catatan' => 'Acara berjalan lancar, pelunasan sudah diterima.',
            ],
        ];

        foreach ($pemesananList as$data) {
            if ($data['paket_layanan_id']) {
                Pemesanan::updateOrCreate(
                    ['kode_pemesanan' => $data['kode_pemesanan']],$data
                );
            }
        }
    }
}
