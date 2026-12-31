@extends('layouts.app')

@section('title', 'Tambah Jadwal Acara')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">TAMBAH JADWAL ACARA</h2>
        <p class="text-muted mb-0">Atur jadwal pelaksanaan acara pernikahan, penugasan MC, dan tim kru</p>
    </div>
    <a href="{{ route('jadwal-acara.index') }}" class="btn btn-outline-dark">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body p-4">
        <form action="{{ route('jadwal-acara.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="pemesanan_id" class="form-label fw-semibold">Pemesanan / Klien</label>
                <select name="pemesanan_id" id="pemesanan_id" class="form-select @error('pemesanan_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Pemesanan --</option>
                    @foreach ($pemesanan as $item)
                        <option value="{{ $item->id }}" data-tanggal="{{ $item->tanggal_acara }}" {{ old('pemesanan_id') == $item->id ? 'selected' : '' }}>
                            {{ $item->kode_pemesanan }} - {{ $item->nama_klien }} ({{ $item->paketLayanan->nama_paket ?? '-' }})
                        </option>
                    @endforeach
                </select>
                @error('pemesanan_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="tanggal_acara" class="form-label fw-semibold">Tanggal Acara</label>
                    <input type="date" name="tanggal_acara" id="tanggal_acara" class="form-control @error('tanggal_acara') is-invalid @enderror" value="{{ old('tanggal_acara') }}" required>
                    @error('tanggal_acara')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label for="jam_mulai" class="form-label fw-semibold">Jam Mulai</label>
                    <input type="time" name="jam_mulai" id="jam_mulai" class="form-control @error('jam_mulai') is-invalid @enderror" value="{{ old('jam_mulai', '08:00') }}" required>
                    @error('jam_mulai')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label for="jam_selesai" class="form-label fw-semibold">Jam Selesai</label>
                    <input type="time" name="jam_selesai" id="jam_selesai" class="form-control @error('jam_selesai') is-invalid @enderror" value="{{ old('jam_selesai', '16:00') }}" required>
                    @error('jam_selesai')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="penanggung_jawab" class="form-label fw-semibold">Penanggung Jawab (PIC)</label>
                    <input type="text" name="penanggung_jawab" id="penanggung_jawab" class="form-control @error('penanggung_jawab') is-invalid @enderror" value="{{ old('penanggung_jawab') }}" placeholder="Contoh: Ibu Suci" required>
                    @error('penanggung_jawab')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="status_jadwal" class="form-label fw-semibold">Status Jadwal</label>
                    <select name="status_jadwal" id="status_jadwal" class="form-select @error('status_jadwal') is-invalid @enderror" required>
                        <option value="Terjadwal" {{ old('status_jadwal') == 'Terjadwal' ? 'selected' : '' }}>Terjadwal</option>
                        <option value="Berlangsung" {{ old('status_jadwal') == 'Berlangsung' ? 'selected' : '' }}>Berlangsung</option>
                        <option value="Selesai" {{ old('status_jadwal') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="Dibatalkan" {{ old('status_jadwal') == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                    @error('status_jadwal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="tim_kru" class="form-label fw-semibold">Tim Kru</label>
                <input type="text" name="tim_kru" id="tim_kru" class="form-control @error('tim_kru') is-invalid @enderror" value="{{ old('tim_kru') }}" placeholder="Contoh: Raka (MC), Dinda (MUA), Tim Dekorasi A" required>
                @error('tim_kru')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="catatan_teknis" class="form-label fw-semibold">Catatan Teknis (Opsional)</label>
                <textarea name="catatan_teknis" id="catatan_teknis" rows="3" class="form-control @error('catatan_teknis') is-invalid @enderror" placeholder="Contoh: Loading dekorasi H-1 pukul 19.00 WIB...">{{ old('catatan_teknis') }}</textarea>
                @error('catatan_teknis')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('jadwal-acara.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-gold">
                    <i class="bi bi-save me-1"></i> Simpan Jadwal
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('pemesanan_id').addEventListener('change', function () {
        const selectedOption = this.options[this.selectedIndex];
        const tanggal = selectedOption.getAttribute('data-tanggal');
        if (tanggal) {
            document.getElementById('tanggal_acara').value = tanggal;
        }
    });
</script>
@endpush
