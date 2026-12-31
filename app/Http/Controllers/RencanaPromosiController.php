<?php

namespace App\Http\Controllers;

use App\Models\RencanaPromosi;
use Illuminate\Http\Request;

class RencanaPromosiController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $rencanaPromosi = RencanaPromosi::when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('judul_konten', 'like', "%{$search}%")
                      ->orWhere('deskripsi', 'like', "%{$search}%")
                      ->orWhere('platform', 'like', "%{$search}%");
                });
            })
            ->when($status, function ($query, $status) {
                $query->where('status_konten', $status);
            })
            ->orderBy('tanggal_publikasi', 'asc')
            ->get();

        return view('rencana-promosi.index', compact('rencanaPromosi', 'search', 'status'));
    }

    public function create()
    {
        return view('rencana-promosi.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul_konten' => 'required|string|max:150',
            'platform' => 'required|string|max:50',
            'tanggal_publikasi' => 'required|date',
            'status_konten' => 'required|string|max:30',
            'deskripsi' => 'nullable|string',
            'tautan_media' => 'nullable|url|max:255',
        ]);

        RencanaPromosi::create($validated);

        return redirect()->route('rencana-promosi.index')
            ->with('success', 'Rencana konten promosi berhasil ditambahkan.');
    }

    public function edit(RencanaPromosi $rencanaPromosi)
    {
        return view('rencana-promosi.edit', compact('rencanaPromosi'));
    }

    public function update(Request $request, RencanaPromosi $rencanaPromosi)
    {
        $validated = $request->validate([
            'judul_konten' => 'required|string|max:150',
            'platform' => 'required|string|max:50',
            'tanggal_publikasi' => 'required|date',
            'status_konten' => 'required|string|max:30',
            'deskripsi' => 'nullable|string',
            'tautan_media' => 'nullable|url|max:255',
        ]);

        $rencanaPromosi->update($validated);

        return redirect()->route('rencana-promosi.index')
            ->with('success', 'Rencana konten promosi berhasil diperbarui.');
    }

    public function destroy(RencanaPromosi $rencanaPromosi)
    {
        $rencanaPromosi->delete();

        return redirect()->route('rencana-promosi.index')
            ->with('success', 'Rencana konten promosi berhasil dihapus.');
    }
}
