<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemesanan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pemesanan', 15)->unique();
            $table->foreignId('paket_layanan_id')->constrained('paket_layanan')->cascadeOnUpdate()->restrictOnDelete();
            $table->string('nama_klien', 100);
            $table->string('no_telepon', 20);
            $table->date('tanggal_acara');
            $table->text('lokasi_acara');
            $table->unsignedInteger('harga_paket');
            $table->unsignedInteger('biaya_transport')->default(0);
            $table->unsignedInteger('total_tagihan');
            $table->unsignedInteger('nominal_dp')->default(0);
            $table->unsignedInteger('sisa_tagihan');
            $table->enum('status_pembayaran', ['Belum Bayar', 'DP', 'Lunas', 'Dibatalkan'])->default('Belum Bayar');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemesanan');
    }
};
