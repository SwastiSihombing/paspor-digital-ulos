<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenis_ulos', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->text('makna');
            $table->text('penggunaan_adat')->nullable();
            $table->string('asal_daerah')->nullable();
            $table->string('foto')->nullable();
            $table->text('sumber_referensi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jenis_ulos');
    }
};
