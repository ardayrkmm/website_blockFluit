@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between gap-3 mb-4">
        <div>
            <h1 class="fw-bold mb-1">Admin Dashboard</h1>
            <p class="text-white-50 mb-0">Ringkasan data BloxFinder dari database.</p>
        </div>
        <a href="{{ route('home') }}" class="btn btn-outline-light align-self-md-center">Kembali ke Website</a>
    </div>

    <div class="row g-4 mb-4">
        @foreach ($stats as $label => $value)
            <div class="col-sm-6 col-xl-4">
                <div class="admin-stat-card p-4 h-100">
                    <p class="text-white-50 mb-2">{{ $label }}</p>
                    <h2 class="display-6 fw-bold mb-0">{{ number_format($value) }}</h2>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-4">
        <div class="col-xl-6">
            <div class="admin-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h4 mb-0">Top 5 Games by Views</h2>
                    <a href="{{ route('admin.games.index') }}" class="text-white-50 small">Manage</a>
                </div>

                <div class="table-responsive">
                    <table class="table admin-table align-middle">
                        <thead>
                            <tr>
                                <th>Game</th>
                                <th>Genre</th>
                                <th class="text-end">Views</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($topViewedGames as $game)
                                <tr>
                                    <td>{{ $game->title }}</td>
                                    <td class="text-white-50">{{ $game->genre?->name ?? 'Tanpa genre' }}</td>
                                    <td class="text-end">{{ number_format($game->views) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-white-50 py-4">Belum ada data game.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-xl-6">
            <div class="admin-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h4 mb-0">Top 5 Games by Rating</h2>
                    <a href="{{ route('admin.reviews.index') }}" class="text-white-50 small">Reviews</a>
                </div>

                <div class="table-responsive">
                    <table class="table admin-table align-middle">
                        <thead>
                            <tr>
                                <th>Game</th>
                                <th class="text-end">Rating</th>
                                <th class="text-end">Reviews</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($topRatedGames as $game)
                                <tr>
                                    <td>{{ $game->title }}</td>
                                    <td class="text-end">{{ number_format($game->reviews_avg_rating, 1) }}/5</td>
                                    <td class="text-end">{{ number_format($game->reviews_count) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-white-50 py-4">Belum ada game yang memiliki rating.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="admin-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h4 mb-0">Review Terbaru</h2>
                    <a href="{{ route('admin.reviews.index') }}" class="text-white-50 small">Lihat Semua</a>
                </div>

                <div class="table-responsive">
                    <table class="table admin-table align-middle">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Game</th>
                                <th class="text-end">Rating</th>
                                <th>Komentar</th>
                                <th class="text-end">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($latestReviews as $review)
                                <tr>
                                    <td>{{ $review->user?->name ?? 'User' }}</td>
                                    <td>{{ $review->game?->title ?? 'Game dihapus' }}</td>
                                    <td class="text-end">{{ $review->rating }}/5</td>
                                    <td class="text-white-50">{{ Str::limit($review->comment ?: 'Tanpa komentar', 80) }}</td>
                                    <td class="text-end text-white-50">{{ $review->created_at->format('d M Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-white-50 py-4">Belum ada review.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
