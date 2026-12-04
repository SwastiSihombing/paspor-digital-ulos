<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('log_scan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ulos_id')->constrained('ulos')->cascadeOnDelete();
            $table->string('ip_hash', 64);
            $table->string('user_agent')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_scan');
    }
};
