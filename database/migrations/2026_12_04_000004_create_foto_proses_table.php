<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('foto_proses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ulos_id')->constrained('ulos')->cascadeOnDelete();
            $table->string('file_path');
            $table->enum('tahap', ['di_alat_tenun', 'selesai']);
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('foto_proses');
    }
};
