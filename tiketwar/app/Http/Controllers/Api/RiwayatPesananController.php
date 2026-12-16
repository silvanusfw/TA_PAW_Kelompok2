<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class RiwayatPesananController extends Controller
{
    public function cari(Request $request): JsonResponse
    {
        // Validasi input kode pesanan.
        $data = $request->validate([
            'kode_pesanan' => ['required', 'string', 'size:16', 'alpha_num:ascii'],
        ]);

        // Mencari pesanan beserta relasi konser, venue, dan genre.
        $pesanan = Pesanan::with([
            'konser.venue',
            'konser.genre',
        ])
            ->where('kode_pesanan', $data['kode_pesanan'])
            ->first();

        // Jika kode pesanan tidak ditemukan.
        if (!$pesanan || $pesanan->kode_pesanan !== $data['kode_pesanan']) {
            return response()->json([
                'message' => 'Pesanan tidak ditemukan.',
            ], 404)
                ->header('Cache-Control', 'no-store');
        }

        // Mengembalikan detail pesanan yang ditemukan.
        return response()->json([
            'data' => [
                'kode_pesanan' => $pesanan->kode_pesanan,
                'nama_konser' => $pesanan->konser->nama,
                'tanggal_konser' => $pesanan->konser->tanggal,
                'kota' => $pesanan->konser->kota,
                'poster_url' => $pesanan->konser->poster_url,
                'venue' => $pesanan->konser->venue?->nama,
                'genre' => $pesanan->konser->genre?->nama,
                'jumlah' => $pesanan->jumlah,
                'harga_satuan' => $pesanan->harga_satuan,
                'total' => $pesanan->total,
                'status' => $pesanan->status,
                'alasan_pembatalan' => $pesanan->status === Pesanan::BATAL
                    ? $pesanan->alasan_pembatalan
                    : null,
                'dibuat' => $pesanan->created_at?->toDateTimeString(),
            ],
        ], 200)
            ->header('Cache-Control', 'no-store');
    }
}