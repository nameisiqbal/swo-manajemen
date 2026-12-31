<?php

namespace App\Http\Controllers;

use App\Models\PaketLayanan;
use App\Models\Pemesanan;
use Illuminate\Http\Request;

class PemesananController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $pemesanan = Pemesanan::with('paketLayanan')
            ->when($search, function ($query, $search) {
                $query->where('nama_klien', 'like', "%{$search}%")
                      ->orWhere('no_telepon', 'like', "%{$search}%")
                      ->orWhere('lokasi_acara', 'like', "%{$search}%");
            })
            ->when($status, function ($query, $status) {
                $query->where('status_pembayaran', $status);
            })
            ->orderBy('id')
            ->get();

        return view('pemesanan.index', compact('pemesanan', 'search', 'status'));
    }

    public function create()
    {
        $paketLayanan = PaketLayanan::orderBy('nama_paket')->get();
        return view('pemesanan.create', compact('paketLayanan'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_pemesanan' => 'required|string|max:15|unique:pemesanan,kode_pemesanan',
            'paket_layanan_id' => 'required|exists:paket_layanan,id',
            'nama_klien' => 'required|string|max:100',
            'no_telepon' => 'required|string|max:20',
            'tanggal_acara' => 'required|date',
            'lokasi_acara' => 'required|string',
            'harga_paket' => 'required|integer|min:0',
            'biaya_transport' => 'nullable|integer|min:0',
            'nominal_dp' => 'nullable|integer|min:0',
            'status_pembayaran' => 'required|in:Belum Bayar,DP,Lunas,Dibatalkan',
            'catatan' => 'nullable|string',
        ]);

        $validated['biaya_transport'] = $validated['biaya_transport'] ?? 0;
        $validated['nominal_dp'] = $validated['nominal_dp'] ?? 0;
        $validated['total_tagihan'] = $validated['harga_paket'] + $validated['biaya_transport'];
        $validated['sisa_tagihan'] = max(0, $validated['total_tagihan'] - $validated['nominal_dp']);

        Pemesanan::create($validated);

        return redirect()->route('pemesanan.index')
            ->with('success', 'Data pemesanan berhasil ditambahkan.');
    }

    public function edit(Pemesanan $pemesanan)
    {
        $paketLayanan = PaketLayanan::orderBy('nama_paket')->get();
        return view('pemesanan.edit', compact('pemesanan', 'paketLayanan'));
    }

    public function update(Request $request, Pemesanan $pemesanan)
    {
        $validated = $request->validate([
            'kode_pemesanan' => 'required|string|max:15|unique:pemesanan,kode_pemesanan,' . $pemesanan->id,
            'paket_layanan_id' => 'required|exists:paket_layanan,id',
            'nama_klien' => 'required|string|max:100',
            'no_telepon' => 'required|string|max:20',
            'tanggal_acara' => 'required|date',
            'lokasi_acara' => 'required|string',
            'harga_paket' => 'required|integer|min:0',
            'biaya_transport' => 'nullable|integer|min:0',
            'nominal_dp' => 'nullable|integer|min:0',
            'status_pembayaran' => 'required|in:Belum Bayar,DP,Lunas,Dibatalkan',
            'catatan' => 'nullable|string',
        ]);

        $validated['biaya_transport'] = $validated['biaya_transport'] ?? 0;
        $validated['nominal_dp'] = $validated['nominal_dp'] ?? 0;
        $validated['total_tagihan'] = $validated['harga_paket'] + $validated['biaya_transport'];
        $validated['sisa_tagihan'] = max(0, $validated['total_tagihan'] - $validated['nominal_dp']);

        $pemesanan->update($validated);

        return redirect()->route('pemesanan.index')
            ->with('success', 'Data pemesanan berhasil diperbarui.');
    }

    public function destroy(Pemesanan $pemesanan)
    {
        $pemesanan->delete();

        return redirect()->route('pemesanan.index')
            ->with('success', 'Data pemesanan berhasil dihapus.');
    }
}
