<?php

namespace Database\Seeders;

use App\Models\Mood;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MoodSeeder extends Seeder
{
    public function run(): void
    {
        $moods = [
            'Santai',
            'Seru Bareng Teman',
            'Menegangkan',
            'Kompetitif',
            'Kreatif',
            'Lucu',
            'Cepat Naik Level',
            'Eksplorasi',
            'Adu Skill',
            'Cerita/Roleplay',
            'Survival',
            'Tantangan Sulit',
        ];

        foreach ($moods as $mood) {
            Mood::updateOrCreate(
                ['slug' => Str::slug($mood)],
                ['name' => $mood]
            );
        }
    }
}
