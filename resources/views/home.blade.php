@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <span class="hero-kicker mb-3">Roblox Game Recommendation</span>
                    <h1 class="hero-title mb-3">Find Your Next Roblox Game</h1>
                    <p class="lead text-soft mb-4">Cari game Roblox berdasarkan mood, genre, dan gaya bermain kamu.</p>
                    <div class="d-flex flex-column flex-sm-row gap-3">
                        <a href="{{ route('finder.index') }}" class="btn btn-blox btn-lg">Mulai Cari Game</a>
                        <a href="{{ route('games.index') }}" class="btn btn-outline-light btn-lg">Lihat Semua Game</a>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="hero-panel p-4">
                        <p class="text-white-50 mb-2">BloxFinder membantu kamu memilih game dari data yang dikurasi admin.</p>
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="hero-mini-card p-3">
                                    <span class="d-block text-white-50 small mb-1">Mood</span>
                                    <strong>Sesuai pilihanmu</strong>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="hero-mini-card p-3">
                                    <span class="d-block text-white-50 small mb-1">Genre</span>
                                    <strong>Dari database</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="section-heading d-flex flex-column flex-md-row justify-content-between gap-3">
                <div>
                    <h2 class="fw-bold mb-2">Featured Games</h2>
                    <p class="text-soft mb-0">Game unggulan yang dipilih oleh admin BloxFinder.</p>
                </div>
                <a href="{{ route('games.index') }}" class="btn btn-outline-light align-self-md-center">Lihat Semua</a>
            </div>

            @forelse ($featuredGames as $game)
                @if ($loop->first)
                    <div class="row g-4">
                @endif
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
                                        @foreach ($game->moods->take(2) as $mood)
                                            <span class="badge text-bg-secondary">{{ $mood->name }}</span>
                                        @endforeach
                                    </div>
                                    <h3 class="h5">{{ $game->title }}</h3>
                                    <p class="text-white-50">{{ Str::limit($game->description, 105) }}</p>
                                    <div class="d-flex flex-wrap gap-2">
                                        <a href="{{ route('games.show', $game->slug) }}" class="btn btn-outline-light btn-sm">Lihat Detail</a>
                                        @include('partials.favorite-button', ['game' => $game])
                                    </div>
                                </div>
                            </div>
                        </div>
                @if ($loop->last)
                    </div>
                @endif
            @empty
                <div class="bf-card empty-state">
                    <span class="empty-state-icon">BF</span>
                    <h3 class="h4 mb-2">Belum ada game unggulan.</h3>
                    <p class="text-white-50 mb-0">Admin dapat menambahkan game melalui dashboard.</p>
                </div>
            @endforelse
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="text-center mb-4">
                <h2 class="fw-bold">Cara Kerja</h2>
                <p class="text-soft mb-0">Tiga langkah sederhana untuk menemukan game yang cocok.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="bf-card interactive-card h-100 p-4">
                        <span class="step-number mb-3">1</span>
                        <h3 class="h5">Pilih mood bermain</h3>
                        <p class="text-white-50 mb-0">Mulai dari santai, kompetitif, menegangkan, sampai kreatif.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="bf-card interactive-card h-100 p-4">
                        <span class="step-number mb-3">2</span>
                        <h3 class="h5">Pilih genre</h3>
                        <p class="text-white-50 mb-0">Filter game berdasarkan kategori Roblox yang kamu suka.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="bf-card interactive-card h-100 p-4">
                        <span class="step-number mb-3">3</span>
                        <h3 class="h5">Dapatkan rekomendasi game</h3>
                        <p class="text-white-50 mb-0">Lihat daftar game yang paling cocok dengan pilihan kamu.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="section-heading d-flex flex-column flex-md-row justify-content-between gap-3">
                <div>
                    <h2 class="fw-bold mb-2">Genre Populer</h2>
                    <p class="text-soft mb-0">Genre yang tersedia di database BloxFinder.</p>
                </div>
            </div>

            @if ($genres->isEmpty())
                <div class="bf-card empty-state">
                    <span class="empty-state-icon">G</span>
                    <h3 class="h4 mb-2">Data genre belum tersedia.</h3>
                    <p class="text-white-50 mb-0">Admin dapat mengisi data genre terlebih dahulu.</p>
                </div>
            @else
                <div class="d-flex flex-wrap gap-2">
                    @foreach ($genres as $genre)
                        <a href="{{ route('games.index', ['genre' => $genre->slug]) }}" class="genre-pill text-decoration-none">
                            {{ $genre->name }}
                            <span>{{ $genre->games_count }}</span>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
