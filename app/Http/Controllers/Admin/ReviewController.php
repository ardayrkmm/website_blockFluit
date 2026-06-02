<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'user' => ['nullable', 'string', 'max:100'],
            'game' => ['nullable', 'string', 'max:150'],
            'rating' => ['nullable', 'integer', 'min:1', 'max:5'],
        ]);

        $reviews = Review::with(['user', 'game'])
            ->when(! empty($filters['user']), function ($query) use ($filters) {
                $query->whereHas('user', function ($userQuery) use ($filters) {
                    $userQuery->where('name', 'like', '%' . $filters['user'] . '%');
                });
            })
            ->when(! empty($filters['game']), function ($query) use ($filters) {
                $query->whereHas('game', function ($gameQuery) use ($filters) {
                    $gameQuery->where('title', 'like', '%' . $filters['game'] . '%');
                });
            })
            ->when(! empty($filters['rating']), function ($query) use ($filters) {
                $query->where('rating', $filters['rating']);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.reviews.index', [
            'reviews' => $reviews,
            'filters' => $filters,
        ]);
    }

    public function destroy(Review $review)
    {
        $review->delete();

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', 'Review berhasil dihapus.');
    }
}
