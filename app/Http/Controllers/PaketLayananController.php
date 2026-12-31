<?php

namespace App\Http\Controllers;

use App\Models\PaketLayanan;
use Illuminate\Http\Request;

class PaketLayananController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $paketLayanan = PaketLayanan::when($search, function ($query, $search) {
            $query->where('nama_paket', 'like', "%{$search}%")
                  ->orWhere('cakupan_layanan', 'like', "%{$search}%")
                  ->orWhere('jumlah_kru', 'like', "%{$search}%");
        })->orderBy('id')->get();

        return view('paket-layanan.index', compact('paketLayanan', 'search'));
    }

    public function create()
    {
        return view('paket-layanan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_paket' => 'required|string|max:10|unique:paket_layanan,kode_paket',
            'nama_paket' => 'required|string|max:100',
            'harga' => 'required|integer|min:0',
            'durasi' => 'required|string|max:50',
            'jumlah_kru' => 'required|string|max:50',
            'cakupan_layanan' => 'required|string',
        ]);

        PaketLayanan::create($validated);

        return redirect()->route('paket-layanan.index')
            ->with('success', 'Paket layanan berhasil ditambahkan.');
    }

    public function edit(PaketLayanan $paketLayanan)
    {
        return view('paket-layanan.edit', compact('paketLayanan'));
    }

    public function update(Request $request, PaketLayanan $paketLayanan)
    {
        $validated = $request->validate([
            'kode_paket' => 'required|string|max:10|unique:paket_layanan,kode_paket,' . $paketLayanan->id,
            'nama_paket' => 'required|string|max:100',
            'harga' => 'required|integer|min:0',
            'durasi' => 'required|string|max:50',
            'jumlah_kru' => 'required|string|max:50',
            'cakupan_layanan' => 'required|string',
        ]);

        $paketLayanan->update($validated);

        return redirect()->route('paket-layanan.index')
            ->with('success', 'Paket layanan berhasil diperbarui.');
    }

    public function destroy(PaketLayanan $paketLayanan)
    {
        $paketLayanan->delete();

        return redirect()->route('paket-layanan.index')
            ->with('success', 'Paket layanan berhasil dihapus.');
    }
}
