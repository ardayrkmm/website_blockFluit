@extends('layouts.admin')

@section('title', 'Reviews')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between gap-3 mb-4">
        <div>
            <h1 class="fw-bold mb-1">Reviews</h1>
            <p class="text-white-50 mb-0">Moderasi review user. Admin hanya dapat menghapus review.</p>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.reviews.index') }}" class="admin-card p-4 mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="user" class="form-label">Search nama user</label>
                <input type="search" id="user" name="user" class="form-control" value="{{ $filters['user'] ?? '' }}" placeholder="Nama user">
            </div>
            <div class="col-md-4">
                <label for="game" class="form-label">Search judul game</label>
                <input type="search" id="game" name="game" class="form-control" value="{{ $filters['game'] ?? '' }}" placeholder="Judul game">
            </div>
            <div class="col-md-2">
                <label for="rating" class="form-label">Rating</label>
                <select id="rating" name="rating" class="form-select">
                    <option value="">Semua</option>
                    @for ($rating = 1; $rating <= 5; $rating++)
                        <option value="{{ $rating }}" @selected((string) ($filters['rating'] ?? '') === (string) $rating)>{{ $rating }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-2 d-grid gap-2">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route('admin.reviews.index') }}" class="btn btn-outline-light">Reset</a>
            </div>
        </div>
    </form>

    <div class="admin-card p-4">
        <div class="table-responsive">
            <table class="table admin-table align-middle">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Game</th>
                        <th class="text-end">Rating</th>
                        <th>Comment</th>
                        <th>Created at</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reviews as $review)
                        <tr>
                            <td>{{ $review->user?->name ?? 'User dihapus' }}</td>
                            <td>{{ $review->game?->title ?? 'Game dihapus' }}</td>
                            <td class="text-end">{{ $review->rating }}/5</td>
                            <td class="text-white-50">{{ Str::limit($review->comment ?: 'Tanpa komentar', 120) }}</td>
                            <td class="text-white-50">{{ $review->created_at->format('d M Y H:i') }}</td>
                            <td>
                                <div class="d-flex justify-content-end">
                                    <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" onsubmit="return confirm('Hapus review ini? Tindakan ini tidak bisa dibatalkan.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-white-50 py-4">Belum ada review yang sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $reviews->links() }}
        </div>
    </div>
@endsection
