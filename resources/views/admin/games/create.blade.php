@extends('layouts.admin')

@section('title', 'Tambah Game')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-1">Tambah Game</h1>
            <p class="text-white-50 mb-0">Input game Roblox baru untuk katalog dan Game Finder.</p>
        </div>
        <a href="{{ route('admin.games.index') }}" class="btn btn-outline-light">Kembali</a>
    </div>

    <div class="admin-card p-4">
        <form method="POST" action="{{ route('admin.games.store') }}" enctype="multipart/form-data" data-slug-form>
            @csrf
            @include('admin.games.form', ['game' => null])
        </form>
    </div>
@endsection
