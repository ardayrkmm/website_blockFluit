@extends('layouts.admin')

@section('title', 'Edit Genre')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-1">Edit Genre</h1>
            <p class="text-white-50 mb-0">Perbarui nama, slug, atau deskripsi genre.</p>
        </div>
        <a href="{{ route('admin.genres.index') }}" class="btn btn-outline-light">Kembali</a>
    </div>

    <div class="admin-card p-4">
        <form method="POST" action="{{ route('admin.genres.update', $genre) }}" data-slug-form>
            @csrf
            @method('PUT')
            @include('admin.genres.form', ['genre' => $genre])
        </form>
    </div>
@endsection
