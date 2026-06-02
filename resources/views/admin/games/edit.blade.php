@extends('layouts.admin')

@section('title', 'Edit Game')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-1">Edit Game</h1>
            <p class="text-white-50 mb-0">Perbarui data game yang tampil di website.</p>
        </div>
        <a href="{{ route('admin.games.index') }}" class="btn btn-outline-light">Kembali</a>
    </div>

    <div class="admin-card p-4">
        <form method="POST" action="{{ route('admin.games.update', $game) }}" enctype="multipart/form-data" data-slug-form>
            @csrf
            @method('PUT')
            @include('admin.games.form', ['game' => $game])
        </form>
    </div>
@endsection
