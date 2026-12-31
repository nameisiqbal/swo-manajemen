@extends('layouts.app')

@section('title', 'Data Pemesanan')

@section('content')
<div class="mb-3">
    <h2 class="fw-bold mb-1">DATA PEMESANAN (BOOKING)</h2>
    <p class="text-muted mb-0">Kelola transaksi pemesanan layanan dan status pembayaran klien</p>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body">
        <!-- Toolbar Atas: Tombol Tambah (Kiri), Pencarian & Filter Status (Kanan) -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <a href="{{ route('pemesanan.create') }}" class="btn btn-gold">
                <i class="bi bi-plus-lg me-1"></i> Tambah Pemesanan
            </a>

            <form action="{{ route('pemesanan.index') }}" method="GET" class="d-flex flex-wrap gap-2 align-items-center">
                <input type="text" name="search" class="form-control" style="width: 210px;" placeholder="Cari nama klien..." value="{{ $search ?? '' }}">

                <select name="status" class="form-select" style="width: 195px;" onchange="this.form.submit()">
                    <option value="">Filter Status: Semua</option>
                    <option value="Belum Bayar" {{ ($status ?? '') == 'Belum Bayar' ? 'selected' : '' }}>Belum Bayar</option>
                    <option value="DP" {{ ($status ?? '') == 'DP' ? 'selected' : '' }}>DP</option>
                    <option value="Lunas" {{ ($status ?? '') == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                    <option value="Dibatalkan" {{ ($status ?? '') == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-dark text-center">
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Klien &amp; No WA</th>
                        <th>Paket</th>
                        <th>Tanggal &amp; Lokasi</th>
                        <th>Rincian Biaya</th>
                        <th>Status</th>
                        <th style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pemesanan as $index => $item)
                        @php
                            $badgeClass = match ($item->status_pembayaran) {
                                'Lunas' => 'bg-success',
                                'DP' => 'bg-info text-dark',
                                'Belum Bayar' => 'bg-warning text-dark',
                                'Dibatalkan' => 'bg-danger',
                                default => 'bg-secondary',
                            };
                        @endphp
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>
                                <div class="fw-semibold">{{ $item->nama_klien }}</div>
                                <div class="small text-muted">{{ $item->no_telepon }}</div>
                            </td>
                            <td class="text-center text-nowrap">{{ $item->paketLayanan->nama_paket ?? '-' }}</td>
                            <td>
                                <div>{{ \Carbon\Carbon::parse($item->tanggal_acara)->translatedFormat('d F Y') }}</div>
                                <div class="small text-muted">{{ $item->lokasi_acara }}</div>
                            </td>
                            <td class="small text-nowrap">
                                <div>Paket: Rp{{ number_format($item->harga_paket, 0, ',', '.') }}</div>
                                <div>Transport: Rp{{ number_format($item->biaya_transport, 0, ',', '.') }}</div>
                                <div>DP: Rp{{ number_format($item->nominal_dp, 0, ',', '.') }}</div>
                                <div class="fw-semibold">Sisa: Rp{{ number_format($item->sisa_tagihan, 0, ',', '.') }}</div>
                            </td>
                            <td class="text-center">
                                <span class="badge {{ $badgeClass }}">{{ $item->status_pembayaran }}</span>
                            </td>
                            <td class="text-center text-nowrap">
                                <a href="{{ route('pemesanan.edit', $item) }}" class="btn btn-sm btn-warning">
                                    Edit
                                </a>
                                <form action="{{ route('pemesanan.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus pemesanan {{ $item->nama_klien }}?')">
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
                            <td colspan="7" class="text-center text-muted py-4">
                                Data pemesanan tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="text-muted small mt-3">
            @if ($pemesanan->count() > 0)
                Menampilkan 1 - {{ $pemesanan->count() }} dari {{ $pemesanan->count() }} data pemesanan
            @else
                Menampilkan 0 data pemesanan
            @endif
        </div>
    </div>
</div>
@endsection
