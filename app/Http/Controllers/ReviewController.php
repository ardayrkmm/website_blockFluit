<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Game $game)
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $existingReview = Review::where('user_id', $request->user()->id)
            ->where('game_id', $game->id)
            ->exists();

        if ($existingReview) {
            return redirect()
                ->route('games.show', $game->slug)
                ->with('error', 'Kamu sudah pernah membuat review untuk game ini.');
        }

        Review::create([
            'user_id' => $request->user()->id,
            'game_id' => $game->id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
        ]);

        return redirect()
            ->route('games.show', $game->slug)
            ->with('success', 'Review berhasil ditambahkan.');
    }

    public function update(Request $request, Review $review)
    {
        abort_if($review->user_id !== $request->user()->id, 403);

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $review->update($validated);

        return redirect()
            ->route('games.show', $review->game->slug)
            ->with('success', 'Review berhasil diperbarui.');
    }

    public function destroy(Request $request, Review $review)
    {
        abort_if($review->user_id !== $request->user()->id, 403);

        $gameSlug = $review->game->slug;
        $review->delete();

        return redirect()
            ->route('games.show', $gameSlug)
            ->with('success', 'Review berhasil dihapus.');
    }
}
