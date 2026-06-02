@extends('layouts.admin')

@section('title', 'Moods')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between gap-3 mb-4">
        <div>
            <h1 class="fw-bold mb-1">Moods</h1>
            <p class="text-white-50 mb-0">Kelola mood untuk rekomendasi Game Finder.</p>
        </div>
        <a href="{{ route('admin.moods.create') }}" class="btn btn-primary align-self-md-center">Tambah Mood</a>
    </div>

    <div class="admin-card p-4">
        <div class="table-responsive">
            <table class="table admin-table align-middle">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Icon</th>
                        <th>Description</th>
                        <th class="text-end">Games</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($moods as $mood)
                        <tr>
                            <td>{{ $mood->name }}</td>
                            <td class="text-white-50">{{ $mood->slug }}</td>
                            <td class="text-white-50">{{ $mood->icon ?: '-' }}</td>
                            <td class="text-white-50">{{ Str::limit($mood->description ?: '-', 80) }}</td>
                            <td class="text-end">{{ $mood->games_count }}</td>
                            <td>
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('admin.moods.edit', $mood) }}" class="btn btn-sm btn-outline-light">Edit</a>
                                    <form method="POST" action="{{ route('admin.moods.destroy', $mood) }}" onsubmit="return confirm('Hapus mood ini? Relasi mood pada game akan ikut terhapus.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-white-50 py-4">Belum ada mood.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $moods->links() }}
        </div>
    </div>
@endsection
