@extends('layouts.app')

@section('title', 'Hasil Game Finder')

@section('content')
    <section class="py-5">
        <div class="container">
            <a href="{{ route('finder.index') }}" class="text-white-50 text-decoration-none">&larr; Ubah Pilihan</a>

            <div class="row g-4 mt-2">
                <div class="col-lg-4">
                    <div class="bf-card p-4">
                        <h1 class="h3 fw-bold mb-3">Ringkasan Pilihan</h1>

                        <div class="mb-3">
                            <p class="text-white-50 small mb-2">Mood</p>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach ($selectedMoods as $mood)
                                    <span class="badge text-bg-secondary">{{ $mood->name }}</span>
                                @endforeach
                            </div>
                        </div>

                        <div class="summary-row">
                            <span>Genre</span>
                            <strong>{{ $selectedGenre?->name ?? 'Semua genre' }}</strong>
                        </div>
                        <div class="summary-row">
                            <span>Difficulty</span>
                            <strong>{{ $selectedDifficulty ? ucfirst($selectedDifficulty) : 'Semua difficulty' }}</strong>
                        </div>
                        <div class="summary-row">
                            <span>Play style</span>
                            <strong>{{ $selectedPlayStyle ? ucfirst($selectedPlayStyle) : 'Semua play style' }}</strong>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="d-flex flex-column flex-md-row justify-content-between gap-3 mb-4">
                        <div>
                            <h2 class="fw-bold mb-2">Rekomendasi Game</h2>
                            <p class="text-soft mb-0">Diurutkan dari mood paling cocok, rating tertinggi, lalu views terbanyak.</p>
                        </div>
                    </div>

                    @if ($games->isEmpty())
                        <div class="bf-card empty-state">
                            <span class="empty-state-icon">?</span>
                            <h3 class="h4 mb-2">Belum ada game yang cocok.</h3>
                            <p class="text-white-50 mb-0">Coba ubah mood atau filter kamu.</p>
                        </div>
                    @else
                        <div class="row g-4">
                            @foreach ($games as $game)
                                <div class="col-md-6">
                                    <div class="bf-card interactive-card h-100 overflow-hidden">
                                        @if ($game->thumbnail)
                                            <img src="{{ $game->thumbnail_url }}" alt="{{ $game->title }}" class="game-thumb">
                                        @else
                                            <div class="game-thumb game-thumb-fallback">
                                                <span>{{ $game->title }}</span>
                                            </div>
                                        @endif
                                        <div class="p-4">
                                            <div class="d-flex flex-wrap gap-2 mb-3">
                                                <span class="badge text-bg-primary">{{ $game->genre?->name ?? 'Tanpa genre' }}</span>
                                                <span class="badge text-bg-success">{{ $game->matched_moods_count }} mood cocok</span>
                                            </div>
                                            <h3 class="h5">{{ $game->title }}</h3>
                                            <p class="text-white-50">{{ Str::limit($game->description, 110) }}</p>
                                            <div class="d-flex flex-wrap gap-2 mb-3">
                                                @include('partials.rating-stars', ['rating' => $game->reviews_avg_rating])
                                                <span class="small text-white-50">Views: {{ number_format($game->views) }}</span>
                                            </div>
                                            <div class="d-flex flex-wrap gap-2">
                                                <a href="{{ route('games.show', $game->slug) }}" class="btn btn-outline-light btn-sm">Lihat Detail</a>
                                                @include('partials.favorite-button', ['game' => $game])
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
