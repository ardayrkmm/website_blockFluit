<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\Genre;
use App\Models\Mood;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TestingGameSeeder extends Seeder
{
    public function run(): void
    {
        $games = [
            [
                'title' => 'Blox Fruits',
                'genre' => 'Adventure',
                'moods' => ['Seru Bareng Teman', 'Kompetitif', 'Cepat Naik Level', 'Eksplorasi'],
                'difficulty' => 'medium',
                'play_style' => 'multiplayer',
                'min_age' => 9,
                'is_featured' => true,
                'views' => 15800,
                'description' => 'Blox Fruits menghadirkan petualangan laut, grinding level, dan pertarungan melawan pemain maupun musuh. Cocok untuk pemain yang suka progres karakter dan bermain bersama teman. Game ini direkomendasikan karena punya dunia luas, variasi kemampuan, dan tujuan jangka panjang.',
            ],
            [
                'title' => 'Brookhaven RP',
                'genre' => 'Roleplay',
                'moods' => ['Santai', 'Cerita/Roleplay', 'Kreatif', 'Seru Bareng Teman'],
                'difficulty' => 'easy',
                'play_style' => 'multiplayer',
                'min_age' => 7,
                'is_featured' => true,
                'views' => 14600,
                'description' => 'Brookhaven RP adalah game roleplay sosial dengan rumah, kendaraan, dan banyak skenario kehidupan sehari-hari. Cocok untuk pemain yang ingin bermain santai dan membuat cerita bersama teman. Game ini direkomendasikan karena mudah dimainkan dan fleksibel untuk berbagai gaya roleplay.',
            ],
            [
                'title' => 'Adopt Me',
                'genre' => 'Roleplay',
                'moods' => ['Santai', 'Lucu', 'Kreatif', 'Seru Bareng Teman'],
                'difficulty' => 'easy',
                'play_style' => 'multiplayer',
                'min_age' => 7,
                'is_featured' => true,
                'views' => 13900,
                'description' => 'Adopt Me berfokus pada merawat pet, mendekorasi rumah, dan berinteraksi dengan pemain lain. Cocok untuk pemain yang suka pengalaman lucu, ringan, dan sosial. Game ini direkomendasikan karena loop bermainnya ramah pemula dan penuh koleksi menarik.',
            ],
            [
                'title' => 'DOORS',
                'genre' => 'Horror',
                'moods' => ['Menegangkan', 'Tantangan Sulit', 'Seru Bareng Teman', 'Eksplorasi'],
                'difficulty' => 'medium',
                'play_style' => 'both',
                'min_age' => 9,
                'is_featured' => true,
                'views' => 13200,
                'description' => 'DOORS membawa pemain melewati ruangan misterius dengan ancaman dan teka-teki yang harus dipahami. Cocok untuk pemain yang suka horror ringan, eksplorasi, dan kerja sama. Game ini direkomendasikan karena atmosfernya kuat dan setiap run terasa menegangkan.',
            ],
            [
                'title' => 'Tower of Hell',
                'genre' => 'Obby',
                'moods' => ['Tantangan Sulit', 'Kompetitif', 'Adu Skill'],
                'difficulty' => 'hard',
                'play_style' => 'multiplayer',
                'min_age' => 7,
                'is_featured' => false,
                'views' => 9800,
                'description' => 'Tower of Hell adalah obby cepat tanpa checkpoint yang menguji presisi dan kesabaran. Cocok untuk pemain yang ingin tantangan mekanik dan kompetisi waktu. Game ini direkomendasikan karena simpel, intens, dan sangat memuaskan saat berhasil.',
            ],
            [
                'title' => 'Murder Mystery 2',
                'genre' => 'Survival',
                'moods' => ['Menegangkan', 'Kompetitif', 'Adu Skill', 'Seru Bareng Teman'],
                'difficulty' => 'medium',
                'play_style' => 'multiplayer',
                'min_age' => 9,
                'is_featured' => true,
                'views' => 11800,
                'description' => 'Murder Mystery 2 mempertemukan sheriff, murderer, dan innocent dalam ronde penuh tebakan. Cocok untuk pemain yang suka deduksi sosial dan momen menegangkan bersama teman. Game ini direkomendasikan karena rondenya singkat namun penuh kejutan.',
            ],
            [
                'title' => 'Arsenal',
                'genre' => 'Fighting',
                'moods' => ['Kompetitif', 'Adu Skill', 'Seru Bareng Teman'],
                'difficulty' => 'medium',
                'play_style' => 'multiplayer',
                'min_age' => 9,
                'is_featured' => false,
                'views' => 9000,
                'description' => 'Arsenal adalah game tembak-tembakan cepat dengan rotasi senjata dan tempo arcade. Cocok untuk pemain yang suka refleks, aim, dan pertandingan singkat. Game ini direkomendasikan karena mudah dimulai tetapi tetap menantang untuk dikuasai.',
            ],
            [
                'title' => 'Blade Ball',
                'genre' => 'Fighting',
                'moods' => ['Kompetitif', 'Adu Skill', 'Tantangan Sulit', 'Seru Bareng Teman'],
                'difficulty' => 'hard',
                'play_style' => 'multiplayer',
                'min_age' => 9,
                'is_featured' => true,
                'views' => 12200,
                'description' => 'Blade Ball menggabungkan timing, refleks, dan kemampuan spesial dalam duel bola berkecepatan tinggi. Cocok untuk pemain kompetitif yang suka adu reaksi. Game ini direkomendasikan karena setiap ronde terasa cepat, tegang, dan mudah dimainkan lagi.',
            ],
            [
                'title' => 'Pet Simulator',
                'genre' => 'Simulator',
                'moods' => ['Santai', 'Cepat Naik Level', 'Lucu', 'Eksplorasi'],
                'difficulty' => 'easy',
                'play_style' => 'both',
                'min_age' => 7,
                'is_featured' => false,
                'views' => 8700,
                'description' => 'Pet Simulator mengajak pemain mengumpulkan pet, membuka area, dan meningkatkan progres secara bertahap. Cocok untuk pemain yang suka koleksi dan gameplay santai. Game ini direkomendasikan karena progresnya jelas dan mudah dinikmati dalam sesi pendek.',
            ],
            [
                'title' => 'Theme Park Tycoon',
                'genre' => 'Tycoon',
                'moods' => ['Kreatif', 'Santai', 'Eksplorasi'],
                'difficulty' => 'medium',
                'play_style' => 'solo',
                'min_age' => 7,
                'is_featured' => false,
                'views' => 7300,
                'description' => 'Theme Park Tycoon memberi pemain ruang untuk membangun taman hiburan sendiri. Cocok untuk pemain kreatif yang suka desain, manajemen, dan eksperimen layout. Game ini direkomendasikan karena memberi kebebasan besar untuk membuat taman impian.',
            ],
            [
                'title' => 'Restaurant Tycoon',
                'genre' => 'Tycoon',
                'moods' => ['Kreatif', 'Santai', 'Cepat Naik Level'],
                'difficulty' => 'easy',
                'play_style' => 'solo',
                'min_age' => 7,
                'is_featured' => false,
                'views' => 6900,
                'description' => 'Restaurant Tycoon mengajak pemain membangun dan mengembangkan restoran dari awal. Cocok untuk pemain yang suka manajemen ringan dan dekorasi. Game ini direkomendasikan karena progres bisnisnya mudah dipahami dan terasa menyenangkan.',
            ],
            [
                'title' => 'Natural Disaster Survival',
                'genre' => 'Survival',
                'moods' => ['Menegangkan', 'Lucu', 'Seru Bareng Teman', 'Survival'],
                'difficulty' => 'medium',
                'play_style' => 'multiplayer',
                'min_age' => 7,
                'is_featured' => false,
                'views' => 8200,
                'description' => 'Natural Disaster Survival menantang pemain bertahan dari berbagai bencana di map berbeda. Cocok untuk pemain yang suka chaos lucu dan momen dramatis bersama teman. Game ini direkomendasikan karena sederhana, cepat, dan selalu menghasilkan kejadian tak terduga.',
            ],
            [
                'title' => 'Build A Boat For Treasure',
                'genre' => 'Adventure',
                'moods' => ['Kreatif', 'Eksplorasi', 'Lucu', 'Seru Bareng Teman'],
                'difficulty' => 'medium',
                'play_style' => 'both',
                'min_age' => 7,
                'is_featured' => false,
                'views' => 7600,
                'description' => 'Build A Boat For Treasure mengajak pemain merancang kapal lalu menguji ketahanannya melewati rintangan. Cocok untuk pemain kreatif yang suka eksperimen dan hasil lucu. Game ini direkomendasikan karena ide sederhana bisa menghasilkan banyak strategi berbeda.',
            ],
            [
                'title' => 'Evade',
                'genre' => 'Horror',
                'moods' => ['Menegangkan', 'Survival', 'Seru Bareng Teman', 'Tantangan Sulit'],
                'difficulty' => 'hard',
                'play_style' => 'multiplayer',
                'min_age' => 9,
                'is_featured' => true,
                'views' => 10400,
                'description' => 'Evade adalah pengalaman survival cepat di mana pemain harus lari, membantu teman, dan menghindari ancaman. Cocok untuk pemain yang suka ketegangan multiplayer dan koordinasi. Game ini direkomendasikan karena tempo permainannya intens dan seru dimainkan bareng.',
            ],
            [
                'title' => 'Piggy',
                'genre' => 'Horror',
                'moods' => ['Menegangkan', 'Cerita/Roleplay', 'Survival', 'Eksplorasi'],
                'difficulty' => 'medium',
                'play_style' => 'both',
                'min_age' => 9,
                'is_featured' => false,
                'views' => 7900,
                'description' => 'Piggy memadukan horror, puzzle, dan cerita dalam misi melarikan diri dari map. Cocok untuk pemain yang suka atmosfer tegang namun tetap punya objektif jelas. Game ini direkomendasikan karena memiliki unsur cerita dan gameplay kerja sama yang kuat.',
            ],
            [
                'title' => 'Anime Fighting Simulator',
                'genre' => 'Anime',
                'moods' => ['Kompetitif', 'Cepat Naik Level', 'Adu Skill'],
                'difficulty' => 'medium',
                'play_style' => 'multiplayer',
                'min_age' => 9,
                'is_featured' => false,
                'views' => 6600,
                'description' => 'Anime Fighting Simulator berfokus pada latihan kekuatan, kemampuan anime, dan pertarungan antar pemain. Cocok untuk pemain yang suka progres karakter dan nuansa anime. Game ini direkomendasikan karena memberi rasa perkembangan yang kuat dari waktu ke waktu.',
            ],
            [
                'title' => 'Anime Champions Simulator',
                'genre' => 'Anime',
                'moods' => ['Cepat Naik Level', 'Eksplorasi', 'Kompetitif'],
                'difficulty' => 'medium',
                'play_style' => 'both',
                'min_age' => 9,
                'is_featured' => false,
                'views' => 6400,
                'description' => 'Anime Champions Simulator mengajak pemain mengumpulkan karakter, meningkatkan tim, dan menjelajahi area bertema anime. Cocok untuk pemain yang suka koleksi dan progression. Game ini direkomendasikan karena sistem upgrade-nya jelas dan cocok untuk sesi grinding.',
            ],
            [
                'title' => 'Car Crushers 2',
                'genre' => 'Racing',
                'moods' => ['Lucu', 'Seru Bareng Teman', 'Kompetitif'],
                'difficulty' => 'easy',
                'play_style' => 'multiplayer',
                'min_age' => 7,
                'is_featured' => false,
                'views' => 6200,
                'description' => 'Car Crushers 2 memberi pengalaman menghancurkan kendaraan, mencoba mobil berbeda, dan ikut mode kompetitif. Cocok untuk pemain yang ingin aksi ringan dan lucu bersama teman. Game ini direkomendasikan karena gameplay-nya mudah dipahami dan memuaskan secara visual.',
            ],
            [
                'title' => 'The Mimic',
                'genre' => 'Horror',
                'moods' => ['Menegangkan', 'Tantangan Sulit', 'Eksplorasi'],
                'difficulty' => 'hard',
                'play_style' => 'both',
                'min_age' => 13,
                'is_featured' => false,
                'views' => 7100,
                'description' => 'The Mimic menawarkan horror atmosferik dengan eksplorasi, cerita, dan ancaman yang intens. Cocok untuk pemain yang mencari pengalaman lebih menyeramkan dan menantang. Game ini direkomendasikan karena presentasi horornya kuat dan terasa sinematik.',
            ],
            [
                'title' => 'Welcome to Bloxburg',
                'genre' => 'Roleplay',
                'moods' => ['Kreatif', 'Santai', 'Cerita/Roleplay'],
                'difficulty' => 'medium',
                'play_style' => 'multiplayer',
                'min_age' => 7,
                'is_featured' => false,
                'views' => 8800,
                'description' => 'Welcome to Bloxburg berfokus pada membangun rumah, bekerja, dan menjalani kehidupan virtual. Cocok untuk pemain yang suka roleplay kreatif dan desain interior. Game ini direkomendasikan karena memberi kebebasan besar untuk membuat gaya hidup virtual sendiri.',
            ],
        ];

        foreach ($games as $gameData) {
            $genre = $this->genre($gameData['genre']);
            $moods = collect($gameData['moods'])
                ->map(fn (string $moodName) => $this->mood($moodName)->id)
                ->all();

            $game = Game::updateOrCreate(
                ['slug' => Str::slug($gameData['title'])],
                [
                    'genre_id' => $genre->id,
                    'title' => $gameData['title'],
                    'description' => $gameData['description'],
                    'thumbnail' => null,
                    'roblox_url' => null,
                    'difficulty' => $gameData['difficulty'],
                    'play_style' => $gameData['play_style'],
                    'min_age' => $gameData['min_age'],
                    'is_featured' => $gameData['is_featured'],
                    'views' => $gameData['views'],
                ]
            );

            $game->moods()->sync($moods);
        }
    }

    private function genre(string $name): Genre
    {
        return Genre::firstOrCreate(
            ['slug' => Str::slug($name)],
            ['name' => $name]
        );
    }

    private function mood(string $name): Mood
    {
        return Mood::firstOrCreate(
            ['slug' => Str::slug($name)],
            ['name' => $name]
        );
    }
}
