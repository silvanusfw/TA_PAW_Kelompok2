<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Venue extends Model
{
    protected $fillable = [
        'nama',
        'kota',
        'alamat',
    ];

    public function konsers(): HasMany
    {
        return $this->hasMany(Konser::class);
    }
}