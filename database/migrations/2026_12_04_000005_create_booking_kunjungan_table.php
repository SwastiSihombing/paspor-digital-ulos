<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_kunjungan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penenun_id')->constrained('penenun')->cascadeOnDelete();
            $table->string('nama_pengunjung');
            $table->string('no_whatsapp', 20);
            $table->date('tanggal_kunjungan');
            $table->unsignedTinyInteger('jumlah_orang');
            $table->enum('jenis_kegiatan', ['lihat_proses', 'kelas_tenun']);
            $table->text('catatan')->nullable();
            $table->enum('status', ['menunggu', 'dikonfirmasi', 'selesai', 'dibatalkan'])->default('menunggu');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_kunjungan');
    }
};
