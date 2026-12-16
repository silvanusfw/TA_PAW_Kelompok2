<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Genre extends Model
{
    protected $fillable = [
        'nama',
    ];

    public function konsers(): HasMany
    {
        return $this->hasMany(Konser::class);
    }
}