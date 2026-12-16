<?php

namespace Database\Seeders;

use App\Models\Venue;
use Illuminate\Database\Seeder;

class VenueSeeder extends Seeder
{
    public function run(): void
    {
        Venue::create([
            'nama_venue' => 'Yoel Music',
            'kota' => 'Yogyakarta',
            'alamat' => 'Jl. Kota',
        ]);

        Venue::create([
            'nama_venue' => 'Echofest',
            'kota' => 'Sleman',
            'alamat' => 'Sadhar',
        ]);

        Venue::create([
            'nama_venue' => 'Prambanan Fest',
            'kota' => 'Sleman',
            'alamat' => 'Jl. Prambanan',
        ]);
    }
}