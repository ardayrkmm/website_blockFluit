@extends('layouts.admin')

@section('title', $title)

@section('content')
    <div class="admin-card p-4 p-lg-5">
        <div class="d-flex flex-column flex-md-row justify-content-between gap-3">
            <div>
                <h1 class="fw-bold mb-2">{{ $title }}</h1>
                <p class="text-white-50 mb-0">{{ $description }}</p>
            </div>

            @isset($count)
                <div class="text-md-end">
                    <p class="text-white-50 mb-1">Total data</p>
                    <strong class="h2">{{ $count }}</strong>
                </div>
            @endisset
        </div>
    </div>
@endsection
