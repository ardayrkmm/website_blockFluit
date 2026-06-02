@extends('layouts.admin')

@section('title', 'Tambah Genre')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-1">Tambah Genre</h1>
            <p class="text-white-50 mb-0">Buat genre baru untuk klasifikasi game.</p>
        </div>
        <a href="{{ route('admin.genres.index') }}" class="btn btn-outline-light">Kembali</a>
    </div>

    <div class="admin-card p-4">
        <form method="POST" action="{{ route('admin.genres.store') }}" data-slug-form>
            @csrf
            @include('admin.genres.form', ['genre' => null])
        </form>
    </div>
@endsection
