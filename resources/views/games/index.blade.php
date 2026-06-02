@extends('layouts.app')

@section('title', 'Games')

@section('content')
    <section class="py-5">
        <div class="container">
            <div class="section-heading d-flex flex-column flex-md-row justify-content-between gap-3">
                <div>
                    <h1 class="fw-bold mb-2">Games</h1>
                    <p class="text-soft mb-0">Daftar game Roblox yang sudah dikurasi admin BloxFinder.</p>
                </div>
                <a href="{{ route('finder.index') }}" class="btn btn-blox align-self-md-center">Cari Berdasarkan Mood</a>
            </div>

            <form method="GET" action="{{ route('games.index') }}" class="bf-card filter-panel p-4 mb-4">
                <div class="row g-3 align-items-end">
                    <div class="col-lg-4">
                        <label for="search" class="form-label">Search</label>
                        <input type="search" id="search" name="search" class="form-control" value="{{ $filters['search'] ?? '' }}" placeholder="Cari judul game">
                    </div>
                    <div class="col-md-4 col-lg-2">
                        <label for="genre" class="form-label">Genre</label>
                        <select id="genre" name="genre" class="form-select">
                            <option value="">Semua genre</option>
                            @foreach ($genres as $genre)
                                <option value="{{ $genre->slug }}" @selected(($filters['genre'] ?? '') === $genre->slug)>{{ $genre->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 col-lg-2">
                        <label for="difficulty" class="form-label">Difficulty</label>
                        <select id="difficulty" name="difficulty" class="form-select">
                            <option value="">Semua</option>
                            @foreach ($difficulties as $difficulty)
                                <option value="{{ $difficulty }}" @selected(($filters['difficulty'] ?? '') === $difficulty)>{{ ucfirst($difficulty) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 col-lg-2">
                        <label for="play_style" class="form-label">Play Style</label>
                        <select id="play_style" name="play_style" class="form-select">
                            <option value="">Semua</option>
                            @foreach ($playStyles as $playStyle)
                                <option value="{{ $playStyle }}" @selected(($filters['play_style'] ?? '') === $playStyle)>{{ ucfirst($playStyle) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-2 d-grid gap-2">
                        <button type="submit" class="btn btn-blox">Filter</button>
                        <a href="{{ route('games.index') }}" class="btn btn-outline-light">Reset</a>
                    </div>
                </div>
            </form>

            @if ($games->isEmpty())
                <div class="bf-card empty-state">
                    <span class="empty-state-icon">?</span>
                    @if ($totalGames === 0)
                        <h2 class="h4 mb-2">Belum ada game yang tersedia.</h2>
                        <p class="text-white-50 mb-0">Silakan cek kembali nanti.</p>
                    @else
                        <h2 class="h4 mb-2">Game tidak ditemukan.</h2>
                        <p class="text-white-50 mb-0">Coba ubah kata pencarian atau filter yang kamu pilih.</p>
                    @endif
                </div>
            @else
                <div class="row g-4">
                    @foreach ($games as $game)
                    <div class="col-md-6 col-lg-4">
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
                                    <span class="badge text-bg-dark">{{ ucfirst($game->difficulty) }}</span>
                                    <span class="badge text-bg-info">{{ ucfirst($game->play_style) }}</span>
                                </div>
                                <h2 class="h4">{{ $game->title }}</h2>
                                <p class="text-white-50">{{ Str::limit($game->description, 120) }}</p>
                                @if ($game->moods->isNotEmpty())
                                    <div class="d-flex flex-wrap gap-2 mb-3">
                                        @foreach ($game->moods->take(3) as $mood)
                                            <span class="small text-white-50">#{{ $mood->name }}</span>
                                        @endforeach
                                    </div>
                                @endif
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="{{ route('games.show', $game->slug) }}" class="btn btn-outline-light btn-sm">Lihat Detail</a>
                                    @include('partials.favorite-button', ['game' => $game])
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="mt-4">
                    {{ $games->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection
