@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold mb-1">DASHBOARD</h2>
    <p class="text-muted mb-0">Selamat datang kembali, Ibu Nur Suci Pebriani (Owner)</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100 rounded-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="small fw-semibold text-secondary">Total Pemesanan</span>
                    <i class="bi bi-receipt fs-5 text-dark"></i>
                </div>
                <h3 class="fw-bold mb-2">{{ $totalPemesanan }} Transaksi</h3>
                <span class="badge bg-light text-dark border">{{ $totalLunas }} Lunas, {{ $totalDP }} DP</span>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100 rounded-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="small fw-semibold text-secondary">Paket Layanan</span>
                    <i class="bi bi-gift fs-5 text-dark"></i>
                </div>
                <h3 class="fw-bold mb-2">{{ $totalPaket }} Paket</h3>
                <span class="badge bg-light text-dark border">Paket A - Paket D</span>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100 rounded-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="small fw-semibold text-secondary">Jadwal Acara Terdekat</span>
                    <i class="bi bi-calendar3 fs-5 text-dark"></i>
                </div>
                <h3 class="fw-bold mb-2">{{ $acaraTerjadwal }} Acara</h3>
                <span class="badge bg-light text-dark border">Minggu Ini</span>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100 rounded-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="small fw-semibold text-secondary">Rencana Konten</span>
                    <i class="bi bi-pencil-square fs-5 text-dark"></i>
                </div>
                <h3 class="fw-bold mb-2">{{ $promosiAktif }} Konten</h3>
                <span class="badge bg-light text-dark border">{{ $totalDraft }} Draft, {{ $totalSiapUnggah }} Terjadwal</span>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Kiri: Jadwal Acara Terdekat -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100 rounded-3">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">JADWAL ACARA TERDEKAT</h5>
                <a href="{{ route('jadwal-acara.index') }}" class="btn btn-sm btn-outline-dark">Lihat Semua</a>
            </div>
            <div class="card-body pt-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Klien</th>
                                <th>Paket</th>
                                <th>Lokasi</th>
                                <th>MC</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($jadwalTerdekat as $jadwal)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($jadwal->tanggal_acara)->translatedFormat('d M Y') }}</td>
                                    <td class="fw-semibold">{{ $jadwal->pemesanan->nama_klien ?? '-' }}</td>
                                    <td>{{ $jadwal->pemesanan->paketLayanan->nama_paket ?? '-' }}</td>
                                    <td>{{ $jadwal->pemesanan->lokasi_acara ?? '-' }}</td>
                                    <td>{{ $jadwal->penanggung_jawab }}</td>
                                    <td><span class="badge bg-dark text-warning">{{ $jadwal->status_jadwal }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">Belum ada jadwal acara terdekat.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Kanan: Rencana Posting Konten (IG) -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100 rounded-3">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Rencana Posting Konten (IG)</h5>
                <a href="{{ route('rencana-promosi.index') }}" class="btn btn-sm btn-outline-dark">Kelola</a>
            </div>
            <div class="card-body pt-0 d-flex flex-column gap-2">
                @forelse ($rencanaTerbaru as $konten)
                    @php
                        $badgeClass = match ($konten->status_konten) {
                            'Sudah Dipublikasikan', 'Dipublikasikan', 'Terbit' => 'bg-success',
                            'Siap Unggah', 'Terjadwal' => 'bg-info',
                            'Draft', 'Draf' => 'bg-warning',
                            default => 'bg-secondary',
                        };
                    @endphp
                    <div class="border rounded-2 px-3 py-2 d-flex justify-content-between align-items-center bg-light">
                        <div class="small fw-semibold me-2">
                            {{ \Carbon\Carbon::parse($konten->tanggal_publikasi)->translatedFormat('d M Y') }} - {{ $konten->judul_konten }}
                        </div>
                        <span class="badge {{ $badgeClass }} text-nowrap">{{ $konten->status_konten }}</span>
                    </div>
                @empty
                    <div class="text-center text-muted py-4 small">Belum ada rencana konten.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
