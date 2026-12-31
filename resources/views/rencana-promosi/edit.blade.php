@extends('layouts.app')

@section('title', 'Edit Rencana Promosi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">EDIT RENCANA KONTEN PROMOSI</h2>
        <p class="text-muted mb-0">Perbarui jadwal dan detail materi promosi {{ $rencanaPromosi->judul_konten }}</p>
    </div>
    <a href="{{ route('rencana-promosi.index') }}" class="btn btn-outline-dark">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body p-4">
        <form action="{{ route('rencana-promosi.update', $rencanaPromosi) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="judul_konten" class="form-label fw-semibold">Judul Konten</label>
                <input type="text" name="judul_konten" id="judul_konten" class="form-control @error('judul_konten') is-invalid @enderror" value="{{ old('judul_konten', $rencanaPromosi->judul_konten) }}" required>
                @error('judul_konten')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="platform" class="form-label fw-semibold">Platform</label>
                    <select name="platform" id="platform" class="form-select @error('platform') is-invalid @enderror" required>
                        <option value="Instagram @suci_weddingorganizer" {{ old('platform', $rencanaPromosi->platform) == 'Instagram @suci_weddingorganizer' ? 'selected' : '' }}>Instagram @suci_weddingorganizer</option>
                        <option value="Instagram" {{ old('platform', $rencanaPromosi->platform) == 'Instagram' ? 'selected' : '' }}>Instagram</option>
                        <option value="TikTok" {{ old('platform', $rencanaPromosi->platform) == 'TikTok' ? 'selected' : '' }}>TikTok</option>
                        <option value="WhatsApp Status" {{ old('platform', $rencanaPromosi->platform) == 'WhatsApp Status' ? 'selected' : '' }}>WhatsApp Status</option>
                        <option value="YouTube Shorts" {{ old('platform', $rencanaPromosi->platform) == 'YouTube Shorts' ? 'selected' : '' }}>YouTube Shorts</option>
                        <option value="Facebook" {{ old('platform', $rencanaPromosi->platform) == 'Facebook' ? 'selected' : '' }}>Facebook</option>
                    </select>
                    @error('platform')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label for="tanggal_publikasi" class="form-label fw-semibold">Tanggal Publikasi</label>
                    <input type="date" name="tanggal_publikasi" id="tanggal_publikasi" class="form-control @error('tanggal_publikasi') is-invalid @enderror" value="{{ old('tanggal_publikasi', \Carbon\Carbon::parse($rencanaPromosi->tanggal_publikasi)->format('Y-m-d')) }}" required>
                    @error('tanggal_publikasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label for="status_konten" class="form-label fw-semibold">Status Konten</label>
                    <select name="status_konten" id="status_konten" class="form-select @error('status_konten') is-invalid @enderror" required>
                        <option value="Draft" {{ old('status_konten', $rencanaPromosi->status_konten) == 'Draft' ? 'selected' : '' }}>Draft</option>
                        <option value="Siap Unggah" {{ old('status_konten', $rencanaPromosi->status_konten) == 'Siap Unggah' ? 'selected' : '' }}>Siap Unggah</option>
                        <option value="Sudah Dipublikasikan" {{ old('status_konten', $rencanaPromosi->status_konten) == 'Sudah Dipublikasikan' ? 'selected' : '' }}>Sudah Dipublikasikan</option>
                        <option value="Ide" {{ old('status_konten', $rencanaPromosi->status_konten) == 'Ide' ? 'selected' : '' }}>Ide</option>
                        <option value="Draf" {{ old('status_konten', $rencanaPromosi->status_konten) == 'Draf' ? 'selected' : '' }}>Draf</option>
                        <option value="Terjadwal" {{ old('status_konten', $rencanaPromosi->status_konten) == 'Terjadwal' ? 'selected' : '' }}>Terjadwal</option>
                        <option value="Terbit" {{ old('status_konten', $rencanaPromosi->status_konten) == 'Terbit' ? 'selected' : '' }}>Terbit</option>
                    </select>
                    @error('status_konten')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="deskripsi" class="form-label fw-semibold">Deskripsi / Caption Singkat (Opsional)</label>
                <textarea name="deskripsi" id="deskripsi" rows="3" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $rencanaPromosi->deskripsi) }}</textarea>
                @error('deskripsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="tautan_media" class="form-label fw-semibold">Tautan Media (Opsional)</label>
                <input type="url" name="tautan_media" id="tautan_media" class="form-control @error('tautan_media') is-invalid @enderror" value="{{ old('tautan_media', $rencanaPromosi->tautan_media) }}">
                @error('tautan_media')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('rencana-promosi.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-gold">
                    <i class="bi bi-save me-1"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
