<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PesananResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'kode_pesanan' => $this->when(
                $request->routeIs('api.pesanan.store'),
                $this->kode_pesanan
            ),
            'konser_id' => $this->konser_id,
            'nama_pemesan' => $this->nama_pemesan,
            'email' => $this->email,
            'jumlah' => $this->jumlah,
            'harga_satuan' => $this->harga_satuan,
            'total' => $this->total,
            'status' => $this->status,
            'alasan_pembatalan' => $this->alasan_pembatalan,
            'dibuat' => $this->created_at?->toDateTimeString(),
        ];
    }
}
