@extends('layouts.app')

@section('title', 'Favorites')

@section('content')
    <section class="py-5">
        <div class="container">
            <div class="section-heading d-flex flex-column flex-md-row justify-content-between gap-3">
                <div>
                    <h1 class="fw-bold mb-2">Favorite Games</h1>
                    <p class="text-soft mb-0">Game Roblox yang sudah kamu simpan.</p>
                </div>
                <a href="{{ route('games.index') }}" class="btn btn-blox align-self-md-center">Cari Game Lain</a>
            </div>

            @if ($games->isEmpty())
                <div class="bf-card empty-state">
                    <span class="empty-state-icon">F</span>
                    <h2 class="h4 mb-2">Kamu belum menyimpan game favorit.</h2>
                    <p class="text-white-50 mb-0">Tambahkan game dari halaman Games atau Detail Game.</p>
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
