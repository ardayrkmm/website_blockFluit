<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Genre;
use App\Models\Mood;
use Illuminate\Http\Request;

class FinderController extends Controller
{
    private array $difficulties = ['easy', 'medium', 'hard'];

    private array $playStyles = ['solo', 'multiplayer', 'both'];

    public function index()
    {
        return view('finder.index', [
            'genres' => Genre::orderBy('name')->get(),
            'moods' => Mood::orderBy('name')->get(),
            'hasGames' => Game::exists(),
            'difficulties' => $this->difficulties,
            'playStyles' => $this->playStyles,
        ]);
    }

    public function result(Request $request)
    {
        $validated = $request->validate([
            'moods' => ['required', 'array', 'min:1'],
            'moods.*' => ['exists:moods,id'],
            'genre_id' => ['nullable', 'exists:genres,id'],
            'difficulty' => ['nullable', 'in:easy,medium,hard'],
            'play_style' => ['nullable', 'in:solo,multiplayer,both'],
        ]);

        $moodIds = $validated['moods'];

        $games = Game::with(['genre', 'moods'])
            ->withIsFavoritedBy($request->user())
            ->withAvg('reviews', 'rating')
            ->withCount([
                'moods as matched_moods_count' => function ($query) use ($moodIds) {
                    $query->whereIn('moods.id', $moodIds);
                },
            ])
            ->whereHas('moods', function ($query) use ($moodIds) {
                $query->whereIn('moods.id', $moodIds);
            })
            ->when(! empty($validated['genre_id']), function ($query) use ($validated) {
                $query->where('genre_id', $validated['genre_id']);
            })
            ->when(! empty($validated['difficulty']), function ($query) use ($validated) {
                $query->where('difficulty', $validated['difficulty']);
            })
            ->when(! empty($validated['play_style']), function ($query) use ($validated) {
                $query->where('play_style', $validated['play_style']);
            })
            ->orderByDesc('matched_moods_count')
            ->orderByDesc('reviews_avg_rating')
            ->orderByDesc('views')
            ->get();

        return view('finder.result', [
            'games' => $games,
            'selectedMoods' => Mood::whereIn('id', $moodIds)->orderBy('name')->get(),
            'selectedGenre' => ! empty($validated['genre_id']) ? Genre::find($validated['genre_id']) : null,
            'selectedDifficulty' => $validated['difficulty'] ?? null,
            'selectedPlayStyle' => $validated['play_style'] ?? null,
        ]);
    }
}
