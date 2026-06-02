<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Genre;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'genre' => ['nullable', 'string', 'exists:genres,slug'],
            'difficulty' => ['nullable', 'in:easy,medium,hard'],
            'play_style' => ['nullable', 'in:solo,multiplayer,both'],
        ]);

        $games = Game::with(['genre', 'moods'])
            ->withIsFavoritedBy($request->user())
            ->when(! empty($filters['search']), function ($query) use ($filters) {
                $query->where('title', 'like', '%' . $filters['search'] . '%');
            })
            ->when(! empty($filters['genre']), function ($query) use ($filters) {
                $query->whereHas('genre', function ($genreQuery) use ($filters) {
                    $genreQuery->where('slug', $filters['genre']);
                });
            })
            ->when(! empty($filters['difficulty']), function ($query) use ($filters) {
                $query->where('difficulty', $filters['difficulty']);
            })
            ->when(! empty($filters['play_style']), function ($query) use ($filters) {
                $query->where('play_style', $filters['play_style']);
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('games.index', [
            'games' => $games,
            'genres' => Genre::orderBy('name')->get(),
            'difficulties' => ['easy', 'medium', 'hard'],
            'playStyles' => ['solo', 'multiplayer', 'both'],
            'filters' => $filters,
            'totalGames' => Game::count(),
        ]);
    }

    public function show(string $slug)
    {
        $game = Game::with([
                'genre',
                'moods',
                'reviews' => fn ($query) => $query->with('user')->latest(),
            ])
            ->withIsFavoritedBy(auth()->user())
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->where('slug', $slug)
            ->firstOrFail();

        $game->increment('views');
        $game->views++;

        return view('games.show', [
            'game' => $game,
            'userReview' => auth()->check()
                ? $game->reviews->firstWhere('user_id', auth()->id())
                : null,
        ]);
    }
}
