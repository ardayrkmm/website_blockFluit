<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Genre;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'featuredGames' => Game::with(['genre', 'moods'])
                ->withIsFavoritedBy(auth()->user())
                ->where('is_featured', true)
                ->latest()
                ->take(6)
                ->get(),
            'genres' => Genre::withCount('games')
                ->orderByDesc('games_count')
                ->orderBy('name')
                ->take(12)
                ->get(),
        ]);
    }
}
