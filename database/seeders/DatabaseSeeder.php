<?php

namespace Database\Seeders;

use App\Models\JadwalAcara;
use App\Models\PaketLayanan;
use App\Models\Pemesanan;
use App\Models\RencanaPromosi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Owner
        User::updateOrCreate(
            ['email' => 'owner@swo.test'],
            [
                'name' => 'Ibu Nur Suci Pebriani',
                'password' => Hash::make('password123'),
            ]
        );

        // 2. Data Paket Layanan (Sesuai Tabel 3.1 & Gambar 4.16)
        $paketA = PaketLayanan::create([
            'kode_paket' => 'PKT-001',
            'nama_paket' => 'Paket A',
            'harga' => 2500000,
            'durasi' => '8 Jam',
            'jumlah_kru' => '2 Kru + 1 MC',
            'cakupan_layanan' => 'Briefing keluarga, penyusunan susunan acara, konfeti, include transport Kab. Subang.',
        ]);

        $paketB = PaketLayanan::create([
            'kode_paket' => 'PKT-002',
            'nama_paket' => 'Paket B',
            'harga' => 3000000,
            'durasi' => '8 Jam',
            'jumlah_kru' => '3 Kru + 1 MC',
            'cakupan_layanan' => 'Briefing keluarga, penyusunan susunan acara, konfeti, include transport Kab. Subang.',
        ]);

        $paketC = PaketLayanan::create([
            'kode_paket' => 'PKT-003',
            'nama_paket' => 'Paket C',
            'harga' => 3500000,
            'durasi' => '10 Jam',
            'jumlah_kru' => '4 Kru + 1 MC',
            'cakupan_layanan' => 'Briefing keluarga, penyusunan susunan acara, konfeti, 10 balon wedding, include transport Kab. Subang.',
        ]);

        $paketD = PaketLayanan::create([
            'kode_paket' => 'PKT-004',
            'nama_paket' => 'Paket D',
            'harga' => 4000000,
            'durasi' => '10 Jam',
            'jumlah_kru' => '5 Kru + 1 MC',
            'cakupan_layanan' => 'Briefing keluarga, penyusunan susunan acara, konfeti, 20 balon wedding, include transport Kab. Subang.',
        ]);

        // 3. Data Pemesanan (Sesuai Gambar 4.17 & tambahan klien ke-4 untuk Gambar 4.19)
        $pms1 = Pemesanan::create([
            'kode_pemesanan' => 'PMS-001',
            'paket_layanan_id' => $paketB->id,
            'nama_klien' => 'Siti & Ahmad',
            'no_telepon' => '081234567890',
            'tanggal_acara' => '2026-12-12',
            'lokasi_acara' => 'Gedung Wisma Subang',
            'harga_paket' => 3000000,
            'biaya_transport' => 0,
            'total_tagihan' => 3000000,
            'nominal_dp' => 500000,
            'sisa_tagihan' => 2500000,
            'status_pembayaran' => 'DP',
            'catatan' => 'Pelunasan paling lambat H-7 atau saat briefing keluarga.',
        ]);

        $pms2 = Pemesanan::create([
            'kode_pemesanan' => 'PMS-002',
            'paket_layanan_id' => $paketC->id,
            'nama_klien' => 'Rina & Budi',
            'no_telepon' => '085678901234',
            'tanggal_acara' => '2026-12-12',
            'lokasi_acara' => 'Masjid Agung Subang',
            'harga_paket' => 3500000,
            'biaya_transport' => 0,
            'total_tagihan' => 3500000,
            'nominal_dp' => 3500000,
            'sisa_tagihan' => 0,
            'status_pembayaran' => 'Lunas',
            'catatan' => 'Sudah lunas termasuk 10 balon wedding.',
        ]);

        $pms3 = Pemesanan::create([
            'kode_pemesanan' => 'PMS-003',
            'paket_layanan_id' => $paketA->id,
            'nama_klien' => 'Dewi & Andi',
            'no_telepon' => '082198765432',
            'tanggal_acara' => '2026-12-19',
            'lokasi_acara' => 'Ostrich Cafe, Purwakarta',
            'harga_paket' => 2500000,
            'biaya_transport' => 300000,
            'total_tagihan' => 2800000,
            'nominal_dp' => 0,
            'sisa_tagihan' => 2800000,
            'status_pembayaran' => 'Belum Bayar',
            'catatan' => 'Tambahan biaya transportasi luar wilayah Kab. Subang.',
        ]);

        $pms4 = Pemesanan::create([
            'kode_pemesanan' => 'PMS-004',
            'paket_layanan_id' => $paketD->id,
            'nama_klien' => 'Lani & Farhan',
            'no_telepon' => '081345678901',
            'tanggal_acara' => '2026-12-26',
            'lokasi_acara' => 'Purwakarta',
            'harga_paket' => 4000000,
            'biaya_transport' => 300000,
            'total_tagihan' => 4300000,
            'nominal_dp' => 1000000,
            'sisa_tagihan' => 3300000,
            'status_pembayaran' => 'DP',
            'catatan' => 'Acara di luar Kab. Subang (Purwakarta), include 20 balon wedding.',
        ]);

        // 4. Data Jadwal Acara & MC (4 data persis Gambar 4.19)
        JadwalAcara::create([
            'pemesanan_id' => $pms1->id,
            'tanggal_acara' => '2026-12-12',
            'jam_mulai' => '08:00',
            'jam_selesai' => '14:00',
            'penanggung_jawab' => 'Suci MC',
            'tim_kru' => '3 Kru + 1 MC',
            'status_jadwal' => 'Selesai',
            'catatan_teknis' => 'MC Utama Ibu Nur Suci Pebriani.',
        ]);

        JadwalAcara::create([
            'pemesanan_id' => $pms2->id,
            'tanggal_acara' => '2026-12-12',
            'jam_mulai' => '09:00',
            'jam_selesai' => '13:00',
            'penanggung_jawab' => 'Ute Senja',
            'tim_kru' => '4 Kru + 1 MC',
            'status_jadwal' => 'Selesai',
            'catatan_teknis' => 'Jadwal paralel tanggal 12 Des 2026, delegasi MC Teh Ute Senja.',
        ]);

        JadwalAcara::create([
            'pemesanan_id' => $pms3->id,
            'tanggal_acara' => '2026-12-19',
            'jam_mulai' => '10:00',
            'jam_selesai' => '15:00',
            'penanggung_jawab' => 'Suci MC',
            'tim_kru' => '2 Kru + 1 MC',
            'status_jadwal' => 'Selesai',
            'catatan_teknis' => 'Acara di luar Kab. Subang (Purwakarta).',
        ]);

        JadwalAcara::create([
            'pemesanan_id' => $pms4->id,
            'tanggal_acara' => '2026-12-26',
            'jam_mulai' => '08:00',
            'jam_selesai' => '13:30',
            'penanggung_jawab' => 'Ica Kirana',
            'tim_kru' => '5 Kru + 1 MC',
            'status_jadwal' => 'Terjadwal',
            'catatan_teknis' => 'Delegasi MC Rekanan Teh Ica Kirana.',
        ]);

        // 5. Data Rencana Konten Promosi IG (Sesuai Gambar 4.15 & 4.20)
        RencanaPromosi::create([
            'judul_konten' => 'SWO on Duty - Akad & Resepsi',
            'platform' => 'Instagram @suci_weddingorganizer',
            'tanggal_publikasi' => '2026-12-15',
            'status_konten' => 'Sudah Dipublikasikan',
            'deskripsi' => 'Momen Akad Siti & Ahmad.',
            'tautan_media' => 'https://instagram.com/suci_weddingorganizer',
        ]);

        RencanaPromosi::create([
            'judul_konten' => 'BTS Crew WO Persiapan Acara',
            'platform' => 'Instagram @suci_weddingorganizer',
            'tanggal_publikasi' => '2026-12-17',
            'status_konten' => 'Siap Unggah',
            'deskripsi' => 'Di balik layar koordinasi tim.',
            'tautan_media' => null,
        ]);

        RencanaPromosi::create([
            'judul_konten' => 'Nikah Yuk? Tips Memilih Paket',
            'platform' => 'Instagram @suci_weddingorganizer',
            'tanggal_publikasi' => '2026-12-23',
            'status_konten' => 'Draft',
            'deskripsi' => 'Panduan pilih Paket A-D.',
            'tautan_media' => null,
        ]);

        RencanaPromosi::create([
            'judul_konten' => 'JJ with Bridesmaid',
            'platform' => 'Instagram @suci_weddingorganizer',
            'tanggal_publikasi' => '2026-12-25',
            'status_konten' => 'Draft',
            'deskripsi' => 'Momen seru resepsi Lani & Farhan.',
            'tautan_media' => null,
        ]);
    }
}
