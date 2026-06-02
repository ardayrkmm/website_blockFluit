@extends('layouts.admin')

@section('title', 'Games')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between gap-3 mb-4">
        <div>
            <h1 class="fw-bold mb-1">Games</h1>
            <p class="text-white-50 mb-0">Kelola data game Roblox yang menjadi sumber utama website.</p>
        </div>
        <a href="{{ route('admin.games.create') }}" class="btn btn-primary align-self-md-center">Tambah Game</a>
    </div>

    <div class="admin-card p-4">
        <div class="table-responsive">
            <table class="table admin-table align-middle">
                <thead>
                    <tr>
                        <th>Game</th>
                        <th>Genre</th>
                        <th>Difficulty</th>
                        <th>Play Style</th>
                        <th class="text-end">Views</th>
                        <th class="text-end">Reviews</th>
                        <th class="text-end">Favorites</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($games as $game)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $game->title }}</div>
                                <div class="text-white-50 small">{{ $game->slug }}</div>
                                @if ($game->is_featured)
                                    <span class="badge text-bg-info mt-2">Featured</span>
                                @endif
                            </td>
                            <td class="text-white-50">{{ $game->genre?->name ?? 'Tanpa genre' }}</td>
                            <td>{{ ucfirst($game->difficulty) }}</td>
                            <td>{{ ucfirst($game->play_style) }}</td>
                            <td class="text-end">{{ number_format($game->views) }}</td>
                            <td class="text-end">{{ number_format($game->reviews_count) }}</td>
                            <td class="text-end">{{ number_format($game->favorites_count) }}</td>
                            <td>
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('games.show', $game->slug) }}" class="btn btn-sm btn-outline-info">View</a>
                                    <a href="{{ route('admin.games.edit', $game) }}" class="btn btn-sm btn-outline-light">Edit</a>
                                    <form method="POST" action="{{ route('admin.games.destroy', $game) }}" onsubmit="return confirm('Hapus game ini? Review, favorite, dan relasi mood game ini akan ikut terhapus.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-white-50 py-4">Belum ada game. Tambahkan game pertama dari dashboard admin.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $games->links() }}
        </div>
    </div>
@endsection
