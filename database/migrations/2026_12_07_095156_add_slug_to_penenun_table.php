<?php

use App\Models\Penenun;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Kolom ditambah boleh kosong dulu, diisi untuk data yang sudah ada,
     * lalu diubah menjadi wajib.
     */
    public function up(): void
    {
        Schema::table('penenun', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('nama');
        });

        DB::table('penenun')->orderBy('id')->each(function (object $penenun): void {
            DB::table('penenun')->where('id', $penenun->id)->update([
                'slug' => Penenun::buatSlugUnik($penenun->nama),
            ]);
        });

        Schema::table('penenun', function (Blueprint $table) {
            $table->string('slug')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('penenun', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });
    }
};
