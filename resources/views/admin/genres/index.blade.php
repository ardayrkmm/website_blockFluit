@extends('layouts.admin')

@section('title', 'Genres')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between gap-3 mb-4">
        <div>
            <h1 class="fw-bold mb-1">Genres</h1>
            <p class="text-white-50 mb-0">Kelola genre game Roblox untuk katalog dan filter.</p>
        </div>
        <a href="{{ route('admin.genres.create') }}" class="btn btn-primary align-self-md-center">Tambah Genre</a>
    </div>

    <div class="admin-card p-4">
        <div class="table-responsive">
            <table class="table admin-table align-middle">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Description</th>
                        <th class="text-end">Games</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($genres as $genre)
                        <tr>
                            <td>{{ $genre->name }}</td>
                            <td class="text-white-50">{{ $genre->slug }}</td>
                            <td class="text-white-50">{{ Str::limit($genre->description ?: '-', 80) }}</td>
                            <td class="text-end">{{ $genre->games_count }}</td>
                            <td>
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('admin.genres.edit', $genre) }}" class="btn btn-sm btn-outline-light">Edit</a>
                                    <form method="POST" action="{{ route('admin.genres.destroy', $genre) }}" onsubmit="return confirm('Hapus genre ini? Game yang memakai genre ini akan menjadi tanpa genre.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-white-50 py-4">Belum ada genre.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $genres->links() }}
        </div>
    </div>
@endsection
