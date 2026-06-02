@extends('layouts.admin')

@section('title', 'Edit Mood')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-1">Edit Mood</h1>
            <p class="text-white-50 mb-0">Perbarui nama, slug, icon, atau deskripsi mood.</p>
        </div>
        <a href="{{ route('admin.moods.index') }}" class="btn btn-outline-light">Kembali</a>
    </div>

    <div class="admin-card p-4">
        <form method="POST" action="{{ route('admin.moods.update', $mood) }}" data-slug-form>
            @csrf
            @method('PUT')
            @include('admin.moods.form', ['mood' => $mood])
        </form>
    </div>
@endsection
