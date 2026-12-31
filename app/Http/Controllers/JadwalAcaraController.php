<?php

namespace App\Http\Controllers;

use App\Models\JadwalAcara;
use App\Models\Pemesanan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class JadwalAcaraController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $bulan = $request->input('bulan');

        $jadwalAcara = JadwalAcara::with('pemesanan.paketLayanan')
            ->when($search, function ($query, $search) {
                $query->where('tanggal_acara', 'like', "%{$search}%")
                    ->orWhere('penanggung_jawab', 'like', "%{$search}%")
                    ->orWhereHas('pemesanan', function ($q) use ($search) {
                        $q->where('nama_klien', 'like', "%{$search}%")
                          ->orWhere('lokasi_acara', 'like', "%{$search}%");
                    });
            })
            ->when($bulan, function ($query, $bulan) {
                [$tahun, $bln] = explode('-', $bulan);
                $query->whereYear('tanggal_acara', $tahun)
                      ->whereMonth('tanggal_acara', $bln);
            })
            ->orderBy('tanggal_acara')
            ->orderBy('jam_mulai')
            ->get();

        // Deteksi tanggal yang memiliki lebih dari 1 acara (jadwal paralel)
        $tanggalParalel = JadwalAcara::selectRaw('tanggal_acara, COUNT(*) as total')
            ->where('status_jadwal', '!=', 'Dibatalkan')
            ->groupBy('tanggal_acara')
            ->having('total', '>', 1)
            ->pluck('tanggal_acara')
            ->map(fn ($tgl) => Carbon::parse($tgl)->format('Y-m-d'))
            ->toArray();

        return view('jadwal-acara.index', compact('jadwalAcara', 'search', 'bulan', 'tanggalParalel'));
    }

    public function create()
    {
        $pemesanan = Pemesanan::with('paketLayanan')->orderBy('tanggal_acara')->get();
        return view('jadwal-acara.create', compact('pemesanan'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pemesanan_id' => 'required|exists:pemesanan,id',
            'tanggal_acara' => 'required|date',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'penanggung_jawab' => 'required|string|max:100',
            'tim_kru' => 'required|string|max:255',
            'status_jadwal' => 'required|in:Terjadwal,Berlangsung,Selesai,Dibatalkan',
            'catatan_teknis' => 'nullable|string',
        ]);

        // Cek bentrok MC hanya jika status jadwal bukan Dibatalkan
        if ($validated['status_jadwal'] !== 'Dibatalkan') {
            $bentrok = $this->cekBentrokMc(
                $validated['tanggal_acara'],
                $validated['jam_mulai'],
                $validated['jam_selesai'],
                $validated['penanggung_jawab']
            );

            if ($bentrok) {
                $tglFormat = Carbon::parse($bentrok->tanggal_acara)->translatedFormat('d M Y');
                $jamMulai = substr($bentrok->jam_mulai, 0, 5);
                $jamSelesai = substr($bentrok->jam_selesai, 0, 5);
                $namaKlien = $bentrok->pemesanan->nama_klien ?? 'klien lain';

                return back()
                    ->withInput()
                    ->withErrors([
                        'penanggung_jawab' => "Jadwal bentrok! {$validated['penanggung_jawab']} sudah bertugas untuk {$namaKlien} pada {$tglFormat} pukul {$jamMulai} - {$jamSelesai}. Silakan delegasikan ke MC rekanan (Ute Senja / Ica Kirana).",
                    ]);
            }
        }

        JadwalAcara::create($validated);

        return redirect()->route('jadwal-acara.index')
            ->with('success', 'Jadwal acara berhasil ditambahkan.');
    }

    public function edit(JadwalAcara $jadwalAcara)
    {
        $pemesanan = Pemesanan::with('paketLayanan')->orderBy('tanggal_acara')->get();
        return view('jadwal-acara.edit', compact('jadwalAcara', 'pemesanan'));
    }

    public function update(Request $request, JadwalAcara $jadwalAcara)
    {
        $validated = $request->validate([
            'pemesanan_id' => 'required|exists:pemesanan,id',
            'tanggal_acara' => 'required|date',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'penanggung_jawab' => 'required|string|max:100',
            'tim_kru' => 'required|string|max:255',
            'status_jadwal' => 'required|in:Terjadwal,Berlangsung,Selesai,Dibatalkan',
            'catatan_teknis' => 'nullable|string',
        ]);

        // Cek bentrok MC (kecualikan jadwal yang sedang diedit)
        if ($validated['status_jadwal'] !== 'Dibatalkan') {
            $bentrok = $this->cekBentrokMc(
                $validated['tanggal_acara'],
                $validated['jam_mulai'],
                $validated['jam_selesai'],
                $validated['penanggung_jawab'],
                $jadwalAcara->id
            );

            if ($bentrok) {
                $tglFormat = Carbon::parse($bentrok->tanggal_acara)->translatedFormat('d M Y');
                $jamMulai = substr($bentrok->jam_mulai, 0, 5);
                $jamSelesai = substr($bentrok->jam_selesai, 0, 5);
                $namaKlien = $bentrok->pemesanan->nama_klien ?? 'klien lain';

                return back()
                    ->withInput()
                    ->withErrors([
                        'penanggung_jawab' => "Jadwal bentrok! {$validated['penanggung_jawab']} sudah bertugas untuk {$namaKlien} pada {$tglFormat} pukul {$jamMulai} - {$jamSelesai}. Silakan delegasikan ke MC rekanan (Ute Senja / Ica Kirana).",
                    ]);
            }
        }

        $jadwalAcara->update($validated);

        return redirect()->route('jadwal-acara.index')
            ->with('success', 'Jadwal acara berhasil diperbarui.');
    }

    public function destroy(JadwalAcara $jadwalAcara)
    {
        $jadwalAcara->delete();

        return redirect()->route('jadwal-acara.index')
            ->with('success', 'Jadwal acara berhasil dihapus.');
    }

    /**
     * Mengecek apakah ada jadwal lain di tanggal & jam yang beririsan dengan MC yang sama.
     */
    private function cekBentrokMc(string $tanggal, string $jamMulai, string $jamSelesai, string $mc, ?int $ignoreId = null): ?JadwalAcara
    {
        return JadwalAcara::with('pemesanan')
            ->whereDate('tanggal_acara', $tanggal)
            ->where('status_jadwal', '!=', 'Dibatalkan')
            ->whereRaw('LOWER(TRIM(penanggung_jawab)) = ?', [strtolower(trim($mc))])
            ->where(function ($query) use ($jamMulai, $jamSelesai) {
                $query->where('jam_mulai', '<', $jamSelesai)
                      ->where('jam_selesai', '>', $jamMulai);
            })
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->first();
    }
}
