@php
    $ratingValue = $rating ? (float) $rating : 0;
    $filledStars = (int) round($ratingValue);
@endphp

<span class="rating-stars" aria-label="Rating {{ $ratingValue ? number_format($ratingValue, 1) : 'belum ada' }}">
    <span>
        @for ($star = 1; $star <= 5; $star++)
            <span class="{{ $star <= $filledStars ? '' : 'stars-muted' }}">&#9733;</span>
        @endfor
    </span>
    <span class="text-white-50 small">{{ $ratingValue ? number_format($ratingValue, 1) . '/5' : 'Belum ada' }}</span>
</span>
