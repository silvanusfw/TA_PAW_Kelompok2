<?php

namespace App\Services;

use App\Models\Konser;
use App\Models\Pesanan;
use Illuminate\Support\Facades\DB;

class PesananService
{
    public function batal(Pesanan $pesanan, string $alasan): ?Pesanan
    {
        return DB::transaction(function () use ($pesanan, $alasan) {
            $terkunci = Pesanan::lockForUpdate()
                ->findOrFail($pesanan->id);

            if ($terkunci->status !== Pesanan::MENUNGGU_BAYAR) {
                return null;
            }

            Konser::lockForUpdate()
                ->findOrFail($terkunci->konser_id)
                ->increment('sisa', $terkunci->jumlah);

            $terkunci->update([
                'status' => Pesanan::BATAL,
                'alasan_pembatalan' => $alasan,
            ]);

            return $terkunci;
        });
    }
}