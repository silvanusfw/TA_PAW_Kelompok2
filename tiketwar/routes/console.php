<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Models\Pesanan;
use App\Services\PesananService;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(function () {
    $batasWaktu = now()->subMinutes(
        config('tiketwar.batas_waktu_bayar_menit')
    );

    $daftarPesanan = Pesanan::where('status', Pesanan::MENUNGGU_BAYAR)
                    ->where('created_at', '<=', $batasWaktu)
                    ->get();

    $pesananService = app(PesananService::class);

    foreach ($daftarPesanan as $pesanan) {
        $pesananService->batal(
            $pesanan,
            'Batas waktu pembayaran terlewati'
        );
    }
})->everyMinute();