<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            GenreSeeder::class,
            MoodSeeder::class,
            AdminSeeder::class,
        ]);

        // TestingGameSeeder hanya untuk kebutuhan testing lokal, bukan data produksi.
        if (app()->environment('local')) {
            $this->call(TestingGameSeeder::class);
        }
    }
}
