@extends('layouts.app')

@section('title', 'Penjadwalan Acara & MC')

@section('content')
<div class="mb-3">
    <h2 class="fw-bold mb-1">PENJADWALAN ACARA <span style="font-family: 'Lora', serif; font-weight: 600;">&amp;</span> MC</h2>
    <p class="text-muted mb-0">Kelola jadwal pelaksanaan acara pernikahan, penugasan MC, dan deteksi jadwal paralel</p>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body">
        <!-- Toolbar Atas: Tombol Atur Jadwal (Kiri), Pencarian & Filter Bulan (Kanan) -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <a href="{{ route('jadwal-acara.create') }}" class="btn btn-gold">
                <i class="bi bi-plus-lg me-1"></i> Atur Jadwal Baru
            </a>

            <form action="{{ route('jadwal-acara.index') }}" method="GET" class="d-flex flex-wrap gap-2 align-items-center">
                <input type="text" name="search" class="form-control" style="width: 230px;" placeholder="Cari tanggal / klien / MC..." value="{{ $search ?? '' }}">

                <select name="bulan" class="form-select" style="width: 215px;" onchange="this.form.submit()">
                    <option value="">Bulan: Semua</option>
                    <option value="2026-12" {{ ($bulan ?? '') == '2026-12' ? 'selected' : '' }}>Bulan: Desember 2026</option>
                    <option value="2027-01" {{ ($bulan ?? '') == '2027-01' ? 'selected' : '' }}>Bulan: Januari 2027</option>
                    <option value="2027-02" {{ ($bulan ?? '') == '2027-02' ? 'selected' : '' }}>Bulan: Februari 2027</option>
                </select>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-dark text-center">
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th style="width: 120px;">Tanggal Acara</th>
                        <th>Klien &amp; Lokasi</th>
                        <th style="width: 120px;">Waktu</th>
                        <th style="width: 120px;">Petugas MC</th>
                        <th style="width: 130px;">Kru Lapangan</th>
                        <th style="width: 100px;">Status</th>
                        <th style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($jadwalAcara as $index => $jadwal)
                        @php
                            $tglKey = \Carbon\Carbon::parse($jadwal->tanggal_acara)->format('Y-m-d');
                            $isParalel = in_array($tglKey, $tanggalParalel ?? []);
                            $badgeClass = match ($jadwal->status_jadwal) {
                                'Selesai' => 'bg-success',
                                'Terjadwal' => 'bg-primary',
                                'Berlangsung' => 'bg-warning text-dark',
                                'Dibatalkan' => 'bg-danger',
                                default => 'bg-secondary',
                            };
                        @endphp
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="text-center">
                                <div>{{ \Carbon\Carbon::parse($jadwal->tanggal_acara)->translatedFormat('d M y') }}</div>
                                @if ($isParalel)
                                    <div class="small fw-semibold text-danger">(Paralel)</div>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $jadwal->pemesanan->nama_klien ?? '-' }}</div>
                                <div class="small text-muted">{{ $jadwal->pemesanan->lokasi_acara ?? '-' }}</div>
                            </td>
                            <td class="text-center text-nowrap">
                                {{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }}
                            </td>
                            <td class="text-center">{{ $jadwal->penanggung_jawab }}</td>
                            <td class="text-center">{{ $jadwal->tim_kru }}</td>
                            <td class="text-center">
                                <span class="badge {{ $badgeClass }}">{{ $jadwal->status_jadwal }}</span>
                            </td>
                            <td class="text-center text-nowrap">
                                <a href="{{ route('jadwal-acara.edit', $jadwal) }}" class="btn btn-sm btn-warning">
                                    Edit
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-dark" data-bs-toggle="modal" data-bs-target="#detailModal{{ $jadwal->id }}">
                                    Detail
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                Data penjadwalan acara tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="text-muted small mt-3">
            @if ($jadwalAcara->count() > 0)
                Menampilkan 1 - {{ $jadwalAcara->count() }} dari {{ $jadwalAcara->count() }} data penjadwalan
            @else
                Menampilkan 0 data penjadwalan
            @endif
        </div>
    </div>
</div>
@endsection

@push('modals')
    <!-- Modal Detail Jadwal (Ditempel langsung di luar .swo-content) -->
    @foreach ($jadwalAcara as $jadwal)
        @php
            $tglKey = \Carbon\Carbon::parse($jadwal->tanggal_acara)->format('Y-m-d');
            $isParalel = in_array($tglKey, $tanggalParalel ?? []);
        @endphp
        <div class="modal fade" id="detailModal{{ $jadwal->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-dark text-white">
                        <h6 class="modal-title fw-bold">Detail Jadwal Acara</h6>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body small">
                        <p class="mb-2"><strong>Klien:</strong> {{ $jadwal->pemesanan->nama_klien ?? '-' }}</p>
                        <p class="mb-2"><strong>Paket:</strong> {{ $jadwal->pemesanan->paketLayanan->nama_paket ?? '-' }}</p>
                        <p class="mb-2"><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($jadwal->tanggal_acara)->translatedFormat('d F Y') }} {{ $isParalel ? '(Jadwal Paralel)' : '' }}</p>
                        <p class="mb-2"><strong>Waktu:</strong> {{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }}</p>
                        <p class="mb-2"><strong>Lokasi:</strong> {{ $jadwal->pemesanan->lokasi_acara ?? '-' }}</p>
                        <p class="mb-2"><strong>Petugas MC:</strong> {{ $jadwal->penanggung_jawab }}</p>
                        <p class="mb-2"><strong>Kru Lapangan:</strong> {{ $jadwal->tim_kru }}</p>
                        <p class="mb-0"><strong>Catatan Teknis:</strong> {{ $jadwal->catatan_teknis ?? '-' }}</p>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <form action="{{ route('jadwal-acara.destroy', $jadwal) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus jadwal {{ $jadwal->pemesanan->nama_klien ?? '' }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus Jadwal</button>
                        </form>
                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endpush
