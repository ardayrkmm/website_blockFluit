@extends('layouts.app')

@section('title', 'Game Finder')

@section('content')
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="text-center mb-4">
                        <h1 class="fw-bold">Game Finder</h1>
                        <p class="text-soft mb-0">Pilih mood, genre, dan gaya bermain untuk menemukan rekomendasi dari database BloxFinder.</p>
                    </div>

                    @if ($moods->isEmpty())
                        <div class="bf-card empty-state mb-4">
                            <span class="empty-state-icon">M</span>
                            <h2 class="h4 mb-2">Data mood belum tersedia.</h2>
                            <p class="text-white-50 mb-0">Admin perlu menambahkan mood terlebih dahulu.</p>
                        </div>
                    @elseif (! $hasGames)
                        <div class="bf-card empty-state mb-4">
                            <span class="empty-state-icon">G</span>
                            <h2 class="h4 mb-2">Belum ada game untuk direkomendasikan.</h2>
                            <p class="text-white-50 mb-0">Sistem tetap siap, tetapi hasil akan kosong sampai admin menambahkan data game.</p>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('finder.result') }}" class="bf-card filter-panel p-4">
                        @csrf
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Mood</label>
                                <div class="row g-3">
                                    @foreach ($moods as $mood)
                                        <div class="col-sm-6 col-lg-4">
                                            <input
                                                type="checkbox"
                                                class="btn-check"
                                                id="mood-{{ $mood->id }}"
                                                name="moods[]"
                                                value="{{ $mood->id }}"
                                                @checked(in_array($mood->id, old('moods', [])))
                                            >
                                            <label for="mood-{{ $mood->id }}" class="mood-card w-100">
                                                <span class="mood-icon">{{ $mood->icon ?: strtoupper(substr($mood->name, 0, 1)) }}</span>
                                                <span>{{ $mood->name }}</span>
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                                @error('moods')
                                    <div class="text-danger small mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="genre_id" class="form-label">Genre</label>
                                <select id="genre_id" name="genre_id" class="form-select">
                                    <option value="">Semua genre</option>
                                    @foreach ($genres as $genre)
                                        <option value="{{ $genre->id }}" @selected((string) old('genre_id') === (string) $genre->id)>{{ $genre->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="difficulty" class="form-label">Difficulty</label>
                                <select id="difficulty" name="difficulty" class="form-select">
                                    <option value="">Semua difficulty</option>
                                    @foreach ($difficulties as $difficulty)
                                        <option value="{{ $difficulty }}" @selected(old('difficulty') === $difficulty)>{{ ucfirst($difficulty) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="play_style" class="form-label">Play style</label>
                                <select id="play_style" name="play_style" class="form-select">
                                    <option value="">Semua play style</option>
                                    @foreach ($playStyles as $playStyle)
                                        <option value="{{ $playStyle }}" @selected(old('play_style') === $playStyle)>{{ ucfirst($playStyle) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-blox w-100" @disabled($moods->isEmpty())>Cari Rekomendasi Game</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
