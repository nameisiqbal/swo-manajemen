<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_acara', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pemesanan_id')->constrained('pemesanan')->cascadeOnUpdate()->cascadeOnDelete();
            $table->date('tanggal_acara');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->string('penanggung_jawab', 100);
            $table->string('tim_kru', 255);
            $table->enum('status_jadwal', ['Terjadwal', 'Berlangsung', 'Selesai', 'Dibatalkan'])->default('Terjadwal');
            $table->text('catatan_teknis')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_acara');
    }
};
