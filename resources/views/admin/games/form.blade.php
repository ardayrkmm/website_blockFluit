@php
    $selectedMoodIds = collect(old('moods', $game?->moods?->pluck('id')->all() ?? []))
        ->map(fn ($id) => (string) $id)
        ->all();
@endphp

<div class="row g-3">
    <div class="col-md-8">
        <label for="title" class="form-label">Title</label>
        <input type="text" id="title" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $game?->title) }}" maxlength="150" required data-slug-source>
        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-4">
        <label for="slug" class="form-label">Slug</label>
        <input type="text" id="slug" name="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug', $game?->slug) }}" required data-slug-target>
        @error('slug')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="genre_id" class="form-label">Genre</label>
        <select id="genre_id" name="genre_id" class="form-select @error('genre_id') is-invalid @enderror">
            <option value="">Tanpa genre</option>
            @foreach ($genres as $genre)
                <option value="{{ $genre->id }}" @selected((string) old('genre_id', $game?->genre_id) === (string) $genre->id)>{{ $genre->name }}</option>
            @endforeach
        </select>
        @error('genre_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-4">
        <label for="difficulty" class="form-label">Difficulty</label>
        <select id="difficulty" name="difficulty" class="form-select @error('difficulty') is-invalid @enderror" required>
            @foreach ($difficulties as $difficulty)
                <option value="{{ $difficulty }}" @selected(old('difficulty', $game?->difficulty ?? 'easy') === $difficulty)>{{ ucfirst($difficulty) }}</option>
            @endforeach
        </select>
        @error('difficulty')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-4">
        <label for="play_style" class="form-label">Play Style</label>
        <select id="play_style" name="play_style" class="form-select @error('play_style') is-invalid @enderror" required>
            @foreach ($playStyles as $playStyle)
                <option value="{{ $playStyle }}" @selected(old('play_style', $game?->play_style ?? 'both') === $playStyle)>{{ ucfirst($playStyle) }}</option>
            @endforeach
        </select>
        @error('play_style')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="thumbnail" class="form-label">Thumbnail Image</label>
        <input type="file" id="thumbnail" name="thumbnail" class="form-control @error('thumbnail') is-invalid @enderror" accept="image/*">
        <div class="form-text text-white-50">Format gambar, maksimal 2MB.</div>
        @if ($game?->thumbnail)
            <div class="mt-2">
                <img src="{{ $game->thumbnail_url }}" alt="{{ $game->title }}" style="max-width: 180px; border-radius: 8px;">
            </div>
        @endif
        @error('thumbnail')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6">
        <label for="roblox_url" class="form-label">Roblox URL</label>
        <input type="url" id="roblox_url" name="roblox_url" class="form-control @error('roblox_url') is-invalid @enderror" value="{{ old('roblox_url', $game?->roblox_url) }}" maxlength="255" placeholder="https://www.roblox.com/games/...">
        @error('roblox_url')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="min_age" class="form-label">Min Age</label>
        <input type="number" id="min_age" name="min_age" class="form-control @error('min_age') is-invalid @enderror" value="{{ old('min_age', $game?->min_age) }}" min="0" max="100">
        @error('min_age')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-8 d-flex align-items-end">
        <div class="form-check">
            <input type="hidden" name="is_featured" value="0">
            <input type="checkbox" id="is_featured" name="is_featured" value="1" class="form-check-input" @checked((bool) old('is_featured', $game?->is_featured ?? false))>
            <label for="is_featured" class="form-check-label">Tampilkan sebagai featured game</label>
        </div>
    </div>

    <div class="col-12">
        <label class="form-label">Moods</label>
        <div class="row g-2">
            @forelse ($moods as $mood)
                <div class="col-sm-6 col-lg-4">
                    <label class="d-flex gap-2 align-items-center p-3 rounded bg-black bg-opacity-25">
                        <input type="checkbox" name="moods[]" value="{{ $mood->id }}" class="form-check-input mt-0" @checked(in_array((string) $mood->id, $selectedMoodIds, true))>
                        <span>{{ $mood->name }}</span>
                    </label>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-white-50 mb-0">Belum ada mood. Tambahkan mood terlebih dahulu jika ingin memakai Game Finder.</p>
                </div>
            @endforelse
        </div>
        @error('moods')
            <div class="text-danger small mt-2">{{ $message }}</div>
        @enderror
        @error('moods.*')
            <div class="text-danger small mt-2">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="description" class="form-label">Description</label>
        <textarea id="description" name="description" rows="6" class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $game?->description) }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 d-flex gap-2">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.games.index') }}" class="btn btn-outline-light">Batal</a>
    </div>
</div>

@include('admin.shared.slug-script')
