<?php

namespace App\Http\Controllers;

use App\Models\JadwalAcara;
use App\Models\PaketLayanan;
use App\Models\Pemesanan;
use App\Models\RencanaPromosi;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPaket = PaketLayanan::count();
        $totalPemesanan = Pemesanan::count();
        $totalLunas = Pemesanan::where('status_pembayaran', 'Lunas')->count();
        $totalDP = Pemesanan::where('status_pembayaran', 'DP')->count();

        $totalPendapatan = Pemesanan::where('status_pembayaran', '!=', 'Dibatalkan')->sum('nominal_dp');
        $acaraTerjadwal = JadwalAcara::where('status_jadwal', 'Terjadwal')->count();

        $totalDraft = RencanaPromosi::whereIn('status_konten', ['Draft', 'Draf'])->count();
        $totalSiapUnggah = RencanaPromosi::whereIn('status_konten', ['Siap Unggah', 'Terjadwal'])->count();
        $promosiAktif = $totalDraft + $totalSiapUnggah;

        $jadwalTerdekat = JadwalAcara::with('pemesanan.paketLayanan')
            ->where('status_jadwal', 'Terjadwal')
            ->orderBy('tanggal_acara')
            ->orderBy('jam_mulai')
            ->take(5)
            ->get();

        $pemesananTerbaru = Pemesanan::with('paketLayanan')
            ->latest()
            ->take(5)
            ->get();

        $rencanaTerbaru = RencanaPromosi::orderBy('tanggal_publikasi', 'asc')
            ->take(3)
            ->get();

        return view('dashboard', compact(
            'totalPaket',
            'totalPemesanan',
            'totalLunas',
            'totalDP',
            'totalPendapatan',
            'acaraTerjadwal',
            'totalDraft',
            'totalSiapUnggah',
            'promosiAktif',
            'jadwalTerdekat',
            'pemesananTerbaru',
            'rencanaTerbaru'
        ));
    }
}
