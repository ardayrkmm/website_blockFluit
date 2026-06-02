<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index(Request $request)
    {
        $games = $request->user()
            ->favoriteGames()
            ->with(['genre', 'moods'])
            ->withIsFavoritedBy($request->user())
            ->latest('favorites.created_at')
            ->paginate(9);

        return view('favorites.index', [
            'games' => $games,
        ]);
    }

    public function store(Request $request, Game $game)
    {
        $request->user()->favoriteGames()->syncWithoutDetaching([$game->id]);

        return back()->with('success', 'Game berhasil ditambahkan ke favorite.');
    }

    public function destroy(Request $request, Game $game)
    {
        $request->user()->favoriteGames()->detach($game->id);

        return back()->with('success', 'Game berhasil dihapus dari favorite.');
    }
}
