@extends('layouts.app')

@section('title', 'Formulir Input Pemesanan')

@section('content')
<div class="mb-3">
    <nav aria-label="breadcrumb" class="small mb-1">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('pemesanan.index') }}" class="text-decoration-none text-dark">Data Pemesanan</a></li>
            <li class="breadcrumb-item active" aria-current="page">Tambah Pemesanan</li>
        </ol>
    </nav>
    <h2 class="fw-bold mb-1">FORMULIR INPUT PEMESANAN (BOOKING)</h2>
    <p class="text-muted mb-0">Isi data pemesanan klien dan rincian biaya paket pernikahan</p>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body p-4">
        <form action="{{ route('pemesanan.store') }}" method="POST">
            @csrf

            <!-- Field tersembunyi untuk menjaga kompatibilitas validasi controller -->
            <input type="hidden" name="kode_pemesanan" value="{{ old('kode_pemesanan', 'PMS-' . str_pad(\App\Models\Pemesanan::count() + 1, 3, '0', STR_PAD_LEFT)) }}">
            <input type="hidden" name="harga_paket" id="harga_paket" value="{{ old('harga_paket', 0) }}">

            <!-- 1. DATA DIRI KLIEN -->
            <h6 class="fw-bold text-uppercase mb-3">1. DATA DIRI KLIEN</h6>
            <div class="row mb-4">
                <div class="col-md-6 mb-3 mb-md-0">
                    <label for="nama_klien" class="form-label fw-semibold small">Nama Klien <span class="text-danger">*</span></label>
                    <input type="text" name="nama_klien" id="nama_klien" class="form-control @error('nama_klien') is-invalid @enderror" value="{{ old('nama_klien') }}" placeholder="Masukkan nama lengkap calon pengantin / pemesan..." required>
                    @error('nama_klien')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="no_telepon" class="form-label fw-semibold small">Nomor Telepon / WhatsApp <span class="text-danger">*</span></label>
                    <input type="text" name="no_telepon" id="no_telepon" class="form-control @error('no_telepon') is-invalid @enderror" value="{{ old('no_telepon') }}" placeholder="Contoh: 081234567890" required>
                    @error('no_telepon')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- 2. DETAIL ACARA PERNIKAHAN -->
            <h6 class="fw-bold text-uppercase mb-3">2. DETAIL ACARA PERNIKAHAN</h6>
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="row">
                        <div class="col-sm-6 mb-3">
                            <label for="paket_layanan_id" class="form-label fw-semibold small">Pilihan Paket Layanan <span class="text-danger">*</span></label>
                            <select name="paket_layanan_id" id="paket_layanan_id" class="form-select @error('paket_layanan_id') is-invalid @enderror" required>
                                <option value="">Pilih Paket Layanan</option>
                                @foreach ($paketLayanan as $paket)
                                    <option value="{{ $paket->id }}" data-harga="{{ $paket->harga }}" {{ old('paket_layanan_id') == $paket->id ? 'selected' : '' }}>
                                        {{ $paket->nama_paket }} (Rp{{ number_format($paket->harga, 0, ',', '.') }})
                                    </option>
                                @endforeach
                            </select>
                            @error('paket_layanan_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label for="tanggal_acara" class="form-label fw-semibold small">Tanggal Acara <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_acara" id="tanggal_acara" class="form-control @error('tanggal_acara') is-invalid @enderror" value="{{ old('tanggal_acara') }}" required>
                            @error('tanggal_acara')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="lokasi_acara" class="form-label fw-semibold small">Alamat Lokasi Acara <span class="text-danger">*</span></label>
                    <textarea name="lokasi_acara" id="lokasi_acara" rows="3" class="form-control @error('lokasi_acara') is-invalid @enderror" placeholder="Masukkan alamat lengkap tempat pelaksanaan acara / gedung / rumah..." required>{{ old('lokasi_acara') }}</textarea>
                    @error('lokasi_acara')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- 3. RINCIAN BIAYA & PEMBAYARAN -->
            <h6 class="fw-bold text-uppercase mb-3">3. RINCIAN BIAYA &amp; PEMBAYARAN</h6>
            <div class="row mb-4">
                <div class="col-md-6 mb-3">
                    <label for="biaya_transport" class="form-label fw-semibold small">Biaya Transportasi Tambahan (Luar Kab. Subang)</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" name="biaya_transport" id="biaya_transport" class="form-control @error('biaya_transport') is-invalid @enderror" value="{{ old('biaya_transport') }}" placeholder="0 (kosongkan jika wilayah Subang)" min="0">
                    </div>
                    @error('biaya_transport')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="nominal_dp" class="form-label fw-semibold small">Uang Muka / Down Payment (DP)</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" name="nominal_dp" id="nominal_dp" class="form-control @error('nominal_dp') is-invalid @enderror" value="{{ old('nominal_dp') }}" placeholder="Contoh: 500000" min="0">
                    </div>
                    @error('nominal_dp')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4">
                    <label for="status_pembayaran" class="form-label fw-semibold small">Status Pembayaran <span class="text-danger">*</span></label>
                    <select name="status_pembayaran" id="status_pembayaran" class="form-select @error('status_pembayaran') is-invalid @enderror" required>
                        <option value="">Pilih Status Pembayaran</option>
                        <option value="Belum Bayar" {{ old('status_pembayaran') == 'Belum Bayar' ? 'selected' : '' }}>Belum Bayar</option>
                        <option value="DP" {{ old('status_pembayaran') == 'DP' ? 'selected' : '' }}>DP</option>
                        <option value="Lunas" {{ old('status_pembayaran') == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                        <option value="Dibatalkan" {{ old('status_pembayaran') == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                    @error('status_pembayaran')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-gold">
                    Simpan Pemesanan
                </button>
                <a href="{{ route('pemesanan.index') }}" class="btn btn-outline-secondary">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const paketSelect = document.getElementById('paket_layanan_id');
    const hargaInput = document.getElementById('harga_paket');

    function syncHargaPaket() {
        const selectedOption = paketSelect.options[paketSelect.selectedIndex];
        const harga = selectedOption ? selectedOption.getAttribute('data-harga') : 0;
        hargaInput.value = harga || 0;
    }

    paketSelect.addEventListener('change', syncHargaPaket);
    syncHargaPaket();
</script>
@endpush
