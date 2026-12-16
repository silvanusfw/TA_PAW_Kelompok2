<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str; 

class Pesanan extends Model
{
    public const MENUNGGU_BAYAR = 'menunggu_bayar';
    public const LUNAS = 'lunas';
    public const BATAL = 'batal';

    protected $fillable = [
            'konser_id',
            'nama_pemesan',
            'email',
            'jumlah',
            'harga_satuan',
            'total',
            'status',
            'alasan_pembatalan',
        ];
    
    protected static function booted(): void
    {
        static::creating(function (Pesanan $pesanan) {
            $pesanan->kode_pesanan = static::generateKodePesanan();
        });
    }

    public static function generateKodePesanan(): string
    {
        do {
            $kode = Str::random(16);
        } while (static::where('kode_pesanan', $kode)->exists());

        return $kode;
    }

    
    public function konser(): BelongsTo
    {
        return $this->belongsTo(Konser::class);
    }

}
