<?php

namespace Database\Seeders;

use App\Models\Konser;
use App\Models\Promotor;
use App\Models\Venue;
use App\Models\Genre;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            VenueSeeder::class,
            GenreSeeder::class,
        ]);

        $yoelMusic = Venue::where('nama_venue', 'Yoel Music')->firstOrFail();
        $echofest = Venue::where('nama_venue', 'Echofest')->firstOrFail();
        $prambananFest = Venue::where('nama_venue', 'Prambanan Fest')->firstOrFail();

        $pop = Genre::where('nama', 'Pop')->firstOrFail();
        $rock = Genre::where('nama', 'Rock')->firstOrFail();
        $indie = Genre::where('nama', 'Indie')->firstOrFail();

        $nusantara = Promotor::create([
            'nama' => 'Nusantara Live',
            'kontak' => 'kontak@nusantaralive.test',
        ]);

        $harmoni = Promotor::create([
            'nama' => 'Harmoni Entertainment',
            'kontak' => 'info@harmoni.test',
        ]);

        $jogja = Promotor::create([
            'nama' => 'Jogja Sound Project',
            'kontak' => 'halo@jogjasound.test',
        ]);

        Konser::create([
            'promotor_id' => $nusantara->id,
            'venue_id' => $yoelMusic->id,
            'genre_id' => $pop->id,
            'nama' => 'Coldplay - Music of the Spheres',
            'kota' => 'Yogyakarta',
            'harga' => 1500000,
            'sisa' => 25,
            'tanggal' => '2027-03-15',
        ]);

        Konser::create([
            'promotor_id' => $nusantara->id,
            'venue_id' => $echofest->id,
            'genre_id' => $pop->id,
            'nama' => 'NCT Dream - The Dream Show',
            'kota' => 'Sleman',
            'harga' => 1200000,
            'sisa' => 0,
            'tanggal' => '2027-04-02',
        ]);

        Konser::create([
            'promotor_id' => $jogja->id,
            'venue_id' => $prambananFest->id,
            'genre_id' => $rock->id,
            'nama' => 'Dewa 19 - Pesta Rakyat',
            'kota' => 'Sleman',
            'harga' => 450000,
            'sisa' => 120,
            'tanggal' => '2027-02-20',
        ]);

        Konser::create([
            'promotor_id' => $harmoni->id,
            'venue_id' => $echofest->id,
            'genre_id' => $indie->id,
            'nama' => 'Festival Musik Pantai',
            'kota' => 'Sleman',
            'harga' => 600000,
            'sisa' => 8,
            'tanggal' => '2027-05-10',
        ]);

        Konser::create([
            'promotor_id' => $harmoni->id,
            'venue_id' => $yoelMusic->id,
            'genre_id' => $indie->id,
            'nama' => 'Malam Akustik Kota',
            'kota' => 'Yogyakarta',
            'harga' => 250000,
            'sisa' => 60,
            'tanggal' => '2027-01-30',
        ]);

        $this->call([
            PesananSeeder::class,
            AdminSeeder::class,
        ]);
    }
}
