@extends('layouts.app')

@section('title', $game->title)

@section('content')
    <section class="py-5">
        <div class="container">
            <a href="{{ route('games.index') }}" class="text-white-50 text-decoration-none">&larr; Kembali ke Games</a>

            <div class="row g-4 mt-2">
                <div class="col-lg-5">
                    <div class="bf-card interactive-card overflow-hidden">
                        @if ($game->thumbnail)
                            <img src="{{ $game->thumbnail_url }}" alt="{{ $game->title }}" class="game-thumb">
                        @else
                            <div class="game-thumb game-thumb-fallback">
                                <span>{{ $game->title }}</span>
                            </div>
                        @endif
                        <div class="p-4">
                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="meta-tile p-3">
                                        <p class="text-white-50 small mb-1">Views</p>
                                        <strong>{{ number_format($game->views) }}</strong>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="meta-tile p-3">
                                        <p class="text-white-50 small mb-1">Rating</p>
                                        @include('partials.rating-stars', ['rating' => $game->reviews_avg_rating])
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="meta-tile p-3">
                                        <p class="text-white-50 small mb-1">Jumlah review</p>
                                        <strong>{{ $game->reviews_count }}</strong>
                                    </div>
                                </div>
                            </div>

                            @if ($game->roblox_url)
                                <a href="{{ $game->roblox_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-blox w-100 mt-4">
                                    Buka di Roblox
                                </a>
                            @endif

                            <div class="mt-3 d-grid">
                                @include('partials.favorite-button', ['game' => $game, 'class' => 'w-100'])
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="bf-card p-4 p-lg-5 h-100">
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <span class="badge text-bg-primary">{{ $game->genre?->name ?? 'Tanpa genre' }}</span>
                            @foreach ($game->moods as $mood)
                                <span class="badge text-bg-secondary">{{ $mood->name }}</span>
                            @endforeach
                        </div>

                        <h1 class="fw-bold mb-3">{{ $game->title }}</h1>

                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                    <div class="meta-tile p-3">
                                    <p class="text-white-50 small mb-1">Difficulty</p>
                                    <strong>{{ ucfirst($game->difficulty) }}</strong>
                                </div>
                            </div>
                            <div class="col-md-4">
                                    <div class="meta-tile p-3">
                                    <p class="text-white-50 small mb-1">Play style</p>
                                    <strong>{{ ucfirst($game->play_style) }}</strong>
                                </div>
                            </div>
                            <div class="col-md-4">
                                    <div class="meta-tile p-3">
                                    <p class="text-white-50 small mb-1">Min age</p>
                                    <strong>{{ $game->min_age ? $game->min_age . '+' : 'Tidak ditentukan' }}</strong>
                                </div>
                            </div>
                        </div>

                        <h2 class="h5">Description</h2>
                        <p class="lead text-soft mb-0">{{ $game->description }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-5">
                    @auth
                        @if ($userReview)
                            <div class="bf-card p-4">
                                <h2 class="h4 mb-3">Review Kamu</h2>
                                <form method="POST" action="{{ route('reviews.update', $userReview) }}">
                                    @csrf
                                    @method('PUT')
                                    <div class="mb-3">
                                        <label for="rating" class="form-label">Rating</label>
                                        <select id="rating" name="rating" class="form-select" required>
                                            @for ($rating = 1; $rating <= 5; $rating++)
                                                <option value="{{ $rating }}" @selected((int) old('rating', $userReview->rating) === $rating)>{{ $rating }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="comment" class="form-label">Comment</label>
                                        <textarea id="comment" name="comment" rows="4" maxlength="1000" class="form-control">{{ old('comment', $userReview->comment) }}</textarea>
                                    </div>
                                    <button type="submit" class="btn btn-blox w-100">Update Review</button>
                                </form>

                                <form method="POST" action="{{ route('reviews.destroy', $userReview) }}" class="mt-3" onsubmit="return confirm('Hapus review kamu?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger w-100">Hapus Review</button>
                                </form>
                            </div>
                        @else
                            <div class="bf-card p-4">
                                <h2 class="h4 mb-3">Tambah Review</h2>
                                <form method="POST" action="{{ route('reviews.store', $game) }}">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="rating" class="form-label">Rating</label>
                                        <select id="rating" name="rating" class="form-select" required>
                                            @for ($rating = 1; $rating <= 5; $rating++)
                                                <option value="{{ $rating }}" @selected((int) old('rating', 5) === $rating)>{{ $rating }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="comment" class="form-label">Comment</label>
                                        <textarea id="comment" name="comment" rows="4" maxlength="1000" class="form-control">{{ old('comment') }}</textarea>
                                    </div>
                                    <button type="submit" class="btn btn-blox w-100">Kirim Review</button>
                                </form>
                            </div>
                        @endif
                    @else
                        <div class="bf-card p-4">
                            <h2 class="h4 mb-2">Ingin menulis review?</h2>
                            <p class="text-white-50 mb-3">Login terlebih dahulu untuk memberikan rating dan komentar.</p>
                            <a href="{{ route('login') }}" class="btn btn-outline-light">Login</a>
                        </div>
                    @endauth
                </div>

                <div class="col-lg-7">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h3 fw-bold mb-0">Reviews</h2>
                        <span class="text-white-50">{{ $game->reviews_count }} review</span>
                    </div>

                    @forelse ($game->reviews as $review)
                        <div class="bf-card p-4 mb-3">
                            <div class="d-flex flex-column flex-md-row justify-content-between gap-2 mb-2">
                                <div>
                                    <strong>{{ $review->user?->name ?? 'User' }}</strong>
                                    <p class="text-white-50 small mb-0">{{ $review->created_at->diffForHumans() }}</p>
                                </div>
                                <span class="badge text-bg-warning align-self-start">{{ $review->rating }}/5</span>
                            </div>
                            @if ($review->comment)
                                <p class="text-soft mb-0">{{ $review->comment }}</p>
                            @else
                                <p class="text-white-50 mb-0">User ini memberi rating tanpa komentar.</p>
                            @endif
                        </div>
                    @empty
                        <div class="bf-card empty-state">
                            <span class="empty-state-icon">&#9733;</span>
                            <p class="text-white-50 mb-0">Belum ada review untuk game ini.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
@endsection
