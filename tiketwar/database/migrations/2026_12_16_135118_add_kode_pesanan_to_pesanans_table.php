<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        // Menambahkan kolom kode pesanan.
        Schema::table('pesanans', function (Blueprint $table) {
            $table->string('kode_pesanan', 16)
                ->nullable()
                ->unique();
        });

        // Memberikan kode pada pesanan yang sudah ada.
        DB::table('pesanans')
            ->whereNull('kode_pesanan')
            ->chunkById(100, function ($pesanans) {
                foreach ($pesanans as $pesanan) {
                    do {
                        $kode = Str::random(16);
                    } while (
                        DB::table('pesanans')
                            ->where('kode_pesanan', $kode)
                            ->exists()
                    );

                    DB::table('pesanans')
                        ->where('id', $pesanan->id)
                        ->update([
                            'kode_pesanan' => $kode,
                        ]);
                }
            });

        // Menjadikan kode pesanan wajib terisi.
        Schema::table('pesanans', function (Blueprint $table) {
            $table->string('kode_pesanan', 16)
                ->nullable(false)
                ->change();
        });
    }

    public function down(): void
    {
        Schema::table('pesanans', function (Blueprint $table) {
            $table->dropUnique(['kode_pesanan']);
            $table->dropColumn('kode_pesanan');
        });
    }
};