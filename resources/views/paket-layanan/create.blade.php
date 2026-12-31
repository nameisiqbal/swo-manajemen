@extends('layouts.app')

@section('title', 'Tambah Paket Layanan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">TAMBAH PAKET LAYANAN</h2>
        <p class="text-muted mb-0">Tambahkan katalog paket pernikahan baru ke dalam sistem</p>
    </div>
    <a href="{{ route('paket-layanan.index') }}" class="btn btn-outline-dark">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body p-4">
        <form action="{{ route('paket-layanan.store') }}" method="POST">
            @csrf

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="kode_paket" class="form-label fw-semibold">Kode Paket</label>
                    <input type="text" name="kode_paket" id="kode_paket" class="form-control @error('kode_paket') is-invalid @enderror" value="{{ old('kode_paket') }}" placeholder="Contoh: PKT-004" required>
                    @error('kode_paket')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-8 mb-3">
                    <label for="nama_paket" class="form-label fw-semibold">Nama Paket</label>
                    <input type="text" name="nama_paket" id="nama_paket" class="form-control @error('nama_paket') is-invalid @enderror" value="{{ old('nama_paket') }}" placeholder="Contoh: Paket Platinum Wedding" required>
                    @error('nama_paket')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="harga" class="form-label fw-semibold">Harga (Rp)</label>
                    <input type="number" name="harga" id="harga" class="form-control @error('harga') is-invalid @enderror" value="{{ old('harga') }}" placeholder="50000000" min="0" required>
                    @error('harga')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label for="durasi" class="form-label fw-semibold">Durasi</label>
                    <input type="text" name="durasi" id="durasi" class="form-control @error('durasi') is-invalid @enderror" value="{{ old('durasi') }}" placeholder="Contoh: 12 Jam" required>
                    @error('durasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label for="jumlah_kru" class="form-label fw-semibold">Jumlah Kru</label>
                    <input type="text" name="jumlah_kru" id="jumlah_kru" class="form-control @error('jumlah_kru') is-invalid @enderror" value="{{ old('jumlah_kru') }}" placeholder="Contoh: 15 Kru" required>
                    @error('jumlah_kru')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-4">
                <label for="cakupan_layanan" class="form-label fw-semibold">Cakupan Layanan</label>
                <textarea name="cakupan_layanan" id="cakupan_layanan" rows="4" class="form-control @error('cakupan_layanan') is-invalid @enderror" placeholder="Tuliskan detail fasilitas dan layanan yang termasuk dalam paket..." required>{{ old('cakupan_layanan') }}</textarea>
                @error('cakupan_layanan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('paket-layanan.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-gold">
                    <i class="bi bi-save me-1"></i> Simpan Paket
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
