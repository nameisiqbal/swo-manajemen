<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paket_layanan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_paket', 10)->unique();
            $table->string('nama_paket', 100);
            $table->unsignedInteger('harga');
            $table->string('durasi', 50);
            $table->string('jumlah_kru', 50);
            $table->text('cakupan_layanan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paket_layanan');
    }
};
