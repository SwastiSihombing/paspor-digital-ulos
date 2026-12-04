<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ulos', function (Blueprint $table) {
            $table->id();
            $table->string('kode_paspor')->unique();
            $table->foreignId('penenun_id')->constrained('penenun')->restrictOnDelete();
            $table->foreignId('jenis_ulos_id')->constrained('jenis_ulos')->restrictOnDelete();
            $table->string('bahan')->nullable();
            $table->string('ukuran')->nullable();
            $table->string('warna')->nullable();
            $table->unsignedInteger('lama_pengerjaan_hari')->nullable();
            $table->date('tanggal_selesai')->nullable();
            $table->unsignedInteger('harga')->nullable();
            $table->enum('status_paspor', ['draft', 'terverifikasi', 'dicabut'])->default('draft');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ulos');
    }
};
