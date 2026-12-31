@extends('layouts.app')

@section('title', 'Data Paket Layanan')

@section('content')
<div class="mb-3">
    <h2 class="fw-bold mb-1">DATA PAKET LAYANAN</h2>
    <p class="text-muted mb-0">Kelola katalog paket pernikahan Suci Wedding Organizer</p>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body">
        <!-- Toolbar Atas: Tombol Tambah (Kiri) & Pencarian (Kanan) -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <a href="{{ route('paket-layanan.create') }}" class="btn btn-gold">
                <i class="bi bi-plus-lg me-1"></i> Tambah Paket
            </a>

            <form action="{{ route('paket-layanan.index') }}" method="GET" class="d-flex" style="max-width: 280px; width: 100%;">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Cari Paket..." value="{{ $search ?? '' }}">
                    <button class="btn btn-outline-secondary" type="submit" title="Cari">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-dark text-center">
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th style="width: 150px;">Nama Paket</th>
                        <th style="width: 160px;">Harga Paket</th>
                        <th>Deskripsi &amp; Fasilitas</th>
                        <th style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($paketLayanan as $index => $paket)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="fw-semibold">{{ $paket->nama_paket }}</td>
                            <td class="text-center text-nowrap">Rp{{ number_format($paket->harga, 0, ',', '.') }}</td>
                            <td>
                                {{ $paket->jumlah_kru }}, {{ $paket->cakupan_layanan }}
                            </td>
                            <td class="text-center text-nowrap">
                                <a href="{{ route('paket-layanan.edit', $paket) }}" class="btn btn-sm btn-warning">
                                    Edit
                                </a>
                                <form action="{{ route('paket-layanan.destroy', $paket) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus {{ $paket->nama_paket }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Data paket layanan tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="text-muted small mt-3">
            @if ($paketLayanan->count() > 0)
                Menampilkan 1 - {{ $paketLayanan->count() }} dari {{ $paketLayanan->count() }} data paket
            @else
                Menampilkan 0 data paket
            @endif
        </div>
    </div>
</div>
@endsection
