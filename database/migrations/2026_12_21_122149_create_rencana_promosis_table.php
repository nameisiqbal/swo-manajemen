<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rencana_promosi', function (Blueprint $table) {
            $table->id();
            $table->string('judul_konten', 150);
            $table->string('platform', 50);
            $table->date('tanggal_publikasi');
            $table->string('status_konten', 30)->default('Draft');
            $table->text('deskripsi')->nullable();
            $table->string('tautan_media', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rencana_promosi');
    }
};
