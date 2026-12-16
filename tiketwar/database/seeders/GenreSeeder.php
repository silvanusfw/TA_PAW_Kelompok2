<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Seeder;

class GenreSeeder extends Seeder
{
    public function run(): void
    {
        Genre::create(['nama' => 'Pop']);
        Genre::create(['nama' => 'Rock']);
        Genre::create(['nama' => 'Indie']);
        Genre::create(['nama' => 'Metal']);
    }
}