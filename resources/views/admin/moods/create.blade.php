@extends('layouts.admin')

@section('title', 'Tambah Mood')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-1">Tambah Mood</h1>
            <p class="text-white-50 mb-0">Buat mood baru untuk Game Finder.</p>
        </div>
        <a href="{{ route('admin.moods.index') }}" class="btn btn-outline-light">Kembali</a>
    </div>

    <div class="admin-card p-4">
        <form method="POST" action="{{ route('admin.moods.store') }}" data-slug-form>
            @csrf
            @include('admin.moods.form', ['mood' => null])
        </form>
    </div>
@endsection
