<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Konser extends Model
{
    use HasFactory;

    protected $fillable = [
        'promotor_id',
        'venue_id',
        'genre_id',
        'nama',
        'kota',
        'harga',
        'sisa',
        'tanggal',
        'deskripsi',
        'poster',
    ];

    protected $appends = ['poster_url'];

    public function promotor(): BelongsTo
    {
        return $this->belongsTo(Promotor::class);
    }

    public function venue(): BelongsTo
    {
        return $this->belongsTo(Venue::class);
    }

    public function genre(): BelongsTo
    {
        return $this->belongsTo(Genre::class);
    }

    public function pesanans(): HasMany
    {
        return $this->hasMany(Pesanan::class);
    }

    public function getPosterUrlAttribute(): string
    {
        if ($this->poster && Storage::disk('public')->exists($this->poster)) {
            return asset('storage/' . $this->poster);
        }

        return asset('images/foto_poster/default-poster.jpg');
    }

}
