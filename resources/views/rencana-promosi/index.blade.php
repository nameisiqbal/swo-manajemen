@extends('layouts.app')

@section('title', 'Rencana Konten Promosi')

@section('content')
<div class="mb-3">
    <h2 class="fw-bold mb-1">RENCANA KONTEN PROMOSI</h2>
    <p class="text-muted mb-0">
        Kelola ide, jadwal unggah, dan status publikasi konten Instagram
        <a href="https://www.instagram.com/suci_weddingorganizer/" target="_blank" rel="noopener noreferrer" class="text-decoration-none fw-semibold text-dark">
            @suci_weddingorganizer <i class="bi bi-box-arrow-up-right small"></i>
        </a>
    </p>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body">
        <!-- Toolbar Atas: Tombol Tambah (Kiri), Pencarian & Filter Status (Kanan) -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <a href="{{ route('rencana-promosi.create') }}" class="btn btn-gold">
                <i class="bi bi-plus-lg me-1"></i> Tambah Konten
            </a>

            <form action="{{ route('rencana-promosi.index') }}" method="GET" class="d-flex flex-wrap gap-2 align-items-center">
                <input type="text" name="search" class="form-control" style="width: 210px;" placeholder="Cari judul konten..." value="{{ $search ?? '' }}">

                <select name="status" class="form-select" style="width: 195px;" onchange="this.form.submit()">
                    <option value="">Status: Semua</option>
                    <option value="Draft" {{ ($status ?? '') == 'Draft' ? 'selected' : '' }}>Draft</option>
                    <option value="Siap Unggah" {{ ($status ?? '') == 'Siap Unggah' ? 'selected' : '' }}>Siap Unggah</option>
                    <option value="Sudah Dipublikasikan" {{ ($status ?? '') == 'Sudah Dipublikasikan' ? 'selected' : '' }}>Sudah Dipublikasikan</option>
                </select>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-dark text-center">
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Judul / Konten Promosi</th>
                        <th>Platform</th>
                        <th style="width: 130px;">Jadwal Posting</th>
                        <th>Deskripsi Konten</th>
                        <th style="width: 150px;">Status</th>
                        <th style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rencanaPromosi as $index => $konten)
                        @php
                            $badgeClass = match ($konten->status_konten) {
                                'Sudah Dipublikasikan', 'Dipublikasikan', 'Terbit' => 'bg-success',
                                'Siap Unggah', 'Terjadwal' => 'bg-info text-dark',
                                'Draft', 'Draf' => 'bg-warning text-dark',
                                default => 'bg-secondary',
                            };
                        @endphp
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="fw-semibold">{{ $konten->judul_konten }}</td>
                            <td class="text-center">
                                @if ($konten->tautan_media)
                                    <a href="{{ $konten->tautan_media }}" target="_blank" rel="noopener noreferrer" class="text-decoration-none fw-semibold text-dark">
                                        {{ $konten->platform }} <i class="bi bi-box-arrow-up-right small ms-1 text-secondary"></i>
                                    </a>
                                @elseif (str_contains(strtolower($konten->platform), 'instagram'))
                                    <a href="https://www.instagram.com/suci_weddingorganizer/" target="_blank" rel="noopener noreferrer" class="text-decoration-none fw-semibold text-dark">
                                        {{ $konten->platform }} <i class="bi bi-box-arrow-up-right small ms-1 text-secondary"></i>
                                    </a>
                                @else
                                    {{ $konten->platform }}
                                @endif
                            </td>
                            <td class="text-center text-nowrap">
                                {{ \Carbon\Carbon::parse($konten->tanggal_publikasi)->translatedFormat('d M Y') }}
                            </td>
                            <td class="small">{{ $konten->deskripsi ?? '-' }}</td>
                            <td class="text-center">
                                <span class="badge {{ $badgeClass }}">{{ $konten->status_konten }}</span>
                            </td>
                            <td class="text-center text-nowrap">
                                <a href="{{ route('rencana-promosi.edit', $konten) }}" class="btn btn-sm btn-warning">
                                    Edit
                                </a>
                                <form action="{{ route('rencana-promosi.destroy', $konten) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus konten {{ $konten->judul_konten }}?')">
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
                                Data rencana konten promosi tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="text-muted small mt-3">
            @if ($rencanaPromosi->count() > 0)
                Menampilkan 1 - {{ $rencanaPromosi->count() }} dari {{ $rencanaPromosi->count() }} data rencana konten
            @else
                Menampilkan 0 data rencana konten
            @endif
        </div>
    </div>
</div>
@endsection
