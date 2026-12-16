<?php

namespace Database\Seeders;

use App\Models\Venue;
use Illuminate\Database\Seeder;

class VenueSeeder extends Seeder
{
    public function run(): void
    {
        Venue::create([
            'nama' => 'Yoel Music'
        ]);

        Venue::create([
            'nama' => 'Echofest'
        ]);

        Venue::create([
            'nama' => 'Prambanan Fest'
        ]);
    }
}