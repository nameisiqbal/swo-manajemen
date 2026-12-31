@extends('layouts.app')

@section('title', 'Edit Pemesanan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">EDIT PEMESANAN</h2>
        <p class="text-muted mb-0">Perbarui data pemesanan dan status pembayaran klien {{ $pemesanan->nama_klien }}</p>
    </div>
    <a href="{{ route('pemesanan.index') }}" class="btn btn-outline-dark">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body p-4">
        <form action="{{ route('pemesanan.update', $pemesanan) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="kode_pemesanan" class="form-label fw-semibold">Kode Pemesanan</label>
                    <input type="text" name="kode_pemesanan" id="kode_pemesanan" class="form-control @error('kode_pemesanan') is-invalid @enderror" value="{{ old('kode_pemesanan', $pemesanan->kode_pemesanan) }}" required>
                    @error('kode_pemesanan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-8 mb-3">
                    <label for="paket_layanan_id" class="form-label fw-semibold">Paket Layanan</label>
                    <select name="paket_layanan_id" id="paket_layanan_id" class="form-select @error('paket_layanan_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Paket Layanan --</option>
                        @foreach ($paketLayanan as $paket)
                            <option value="{{ $paket->id }}" data-harga="{{ $paket->harga }}" {{ old('paket_layanan_id', $pemesanan->paket_layanan_id) == $paket->id ? 'selected' : '' }}>
                                {{ $paket->nama_paket }} (Rp {{ number_format($paket->harga, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                    @error('paket_layanan_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nama_klien" class="form-label fw-semibold">Nama Klien</label>
                    <input type="text" name="nama_klien" id="nama_klien" class="form-control @error('nama_klien') is-invalid @enderror" value="{{ old('nama_klien', $pemesanan->nama_klien) }}" required>
                    @error('nama_klien')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="no_telepon" class="form-label fw-semibold">No. Telepon / WhatsApp</label>
                    <input type="text" name="no_telepon" id="no_telepon" class="form-control @error('no_telepon') is-invalid @enderror" value="{{ old('no_telepon', $pemesanan->no_telepon) }}" required>
                    @error('no_telepon')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="tanggal_acara" class="form-label fw-semibold">Tanggal Acara</label>
                    <input type="date" name="tanggal_acara" id="tanggal_acara" class="form-control @error('tanggal_acara') is-invalid @enderror" value="{{ old('tanggal_acara', \Carbon\Carbon::parse($pemesanan->tanggal_acara)->format('Y-m-d')) }}" required>
                    @error('tanggal_acara')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="status_pembayaran" class="form-label fw-semibold">Status Pembayaran</label>
                    <select name="status_pembayaran" id="status_pembayaran" class="form-select @error('status_pembayaran') is-invalid @enderror" required>
                        <option value="Belum Bayar" {{ old('status_pembayaran', $pemesanan->status_pembayaran) == 'Belum Bayar' ? 'selected' : '' }}>Belum Bayar</option>
                        <option value="DP" {{ old('status_pembayaran', $pemesanan->status_pembayaran) == 'DP' ? 'selected' : '' }}>DP</option>
                        <option value="Lunas" {{ old('status_pembayaran', $pemesanan->status_pembayaran) == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                        <option value="Dibatalkan" {{ old('status_pembayaran', $pemesanan->status_pembayaran) == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                    @error('status_pembayaran')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="lokasi_acara" class="form-label fw-semibold">Lokasi Acara</label>
                <textarea name="lokasi_acara" id="lokasi_acara" rows="2" class="form-control @error('lokasi_acara') is-invalid @enderror" required>{{ old('lokasi_acara', $pemesanan->lokasi_acara) }}</textarea>
                @error('lokasi_acara')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="harga_paket" class="form-label fw-semibold">Harga Paket (Rp)</label>
                    <input type="number" name="harga_paket" id="harga_paket" class="form-control @error('harga_paket') is-invalid @enderror" value="{{ old('harga_paket', $pemesanan->harga_paket) }}" min="0" required>
                    @error('harga_paket')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label for="biaya_transport" class="form-label fw-semibold">Biaya Transport (Rp)</label>
                    <input type="number" name="biaya_transport" id="biaya_transport" class="form-control @error('biaya_transport') is-invalid @enderror" value="{{ old('biaya_transport', $pemesanan->biaya_transport) }}" min="0">
                    @error('biaya_transport')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label for="nominal_dp" class="form-label fw-semibold">Nominal DP / Dibayar (Rp)</label>
                    <input type="number" name="nominal_dp" id="nominal_dp" class="form-control @error('nominal_dp') is-invalid @enderror" value="{{ old('nominal_dp', $pemesanan->nominal_dp) }}" min="0">
                    @error('nominal_dp')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-4">
                <label for="catatan" class="form-label fw-semibold">Catatan (Opsional)</label>
                <textarea name="catatan" id="catatan" rows="2" class="form-control @error('catatan') is-invalid @enderror">{{ old('catatan', $pemesanan->catatan) }}</textarea>
                @error('catatan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('pemesanan.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-gold">
                    <i class="bi bi-save me-1"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('paket_layanan_id').addEventListener('change', function () {
        const selectedOption = this.options[this.selectedIndex];
        const harga = selectedOption.getAttribute('data-harga');
        if (harga) {
            document.getElementById('harga_paket').value = harga;
        }
    });
</script>
@endpush
