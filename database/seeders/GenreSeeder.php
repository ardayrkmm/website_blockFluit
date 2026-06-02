<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class GenreSeeder extends Seeder
{
    public function run(): void
    {
        $genres = [
            'Horror',
            'Simulator',
            'Tycoon',
            'Roleplay',
            'Adventure',
            'Obby',
            'Anime',
            'Fighting',
            'Survival',
            'Racing',
            'Puzzle',
            'Casual',
        ];

        foreach ($genres as $genre) {
            Genre::updateOrCreate(
                ['slug' => Str::slug($genre)],
                ['name' => $genre]
            );
        }
    }
}
