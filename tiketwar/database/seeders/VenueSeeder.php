<?php

namespace Database\Seeders;

use App\Models\Venue;
use Illuminate\Database\Seeder;

class VenueSeeder extends Seeder
{
    public function run(): void
    {
        Venue::create([
            'nama' => 'Yoel Music',
            'kota' => 'Yogyakarta',
            'alamat' => 'Jl. Kota',
        ]);

        Venue::create([
            'nama' => 'Echofest',
            'kota' => 'Sleman',
            'alamat' => 'Sadhar',
        ]);

        Venue::create([
            'nama' => 'Prambanan Fest',
            'kota' => 'Sleman',
            'alamat' => 'Jl. Prambanan',
        ]);
    }
}