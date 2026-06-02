@php
    $isFavorited = $game->isFavoritedBy(auth()->user());
@endphp

@auth
    @if ($isFavorited)
        <form method="POST" action="{{ route('favorites.destroy', $game) }}" onsubmit="return confirm('Hapus game ini dari favorite?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger {{ $class ?? 'btn-sm' }}">Hapus Favorite</button>
        </form>
    @else
        <form method="POST" action="{{ route('favorites.store', $game) }}">
            @csrf
            <button type="submit" class="btn btn-blox {{ $class ?? 'btn-sm' }}">Tambah Favorite</button>
        </form>
    @endif
@else
    <a href="{{ route('login') }}" class="btn btn-outline-light {{ $class ?? 'btn-sm' }}">Tambah Favorite</a>
@endauth
