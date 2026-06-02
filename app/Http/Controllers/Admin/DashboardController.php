<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use App\Models\Game;
use App\Models\Genre;
use App\Models\Mood;
use App\Models\Review;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'stats' => [
                'Total games' => Game::count(),
                'Total genres' => Genre::count(),
                'Total moods' => Mood::count(),
                'Total users' => User::count(),
                'Total reviews' => Review::count(),
                'Total favorites' => Favorite::count(),
            ],
            'topViewedGames' => Game::with('genre')
                ->orderByDesc('views')
                ->take(5)
                ->get(),
            'topRatedGames' => Game::with('genre')
                ->withAvg('reviews', 'rating')
                ->withCount('reviews')
                ->having('reviews_count', '>', 0)
                ->orderByDesc('reviews_avg_rating')
                ->orderByDesc('reviews_count')
                ->take(5)
                ->get(),
            'latestReviews' => Review::with(['user', 'game'])
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }
}
