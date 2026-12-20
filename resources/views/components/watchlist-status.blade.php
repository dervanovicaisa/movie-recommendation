@props(['movie', 'savedMovie', 'movieType'])

<div class="watchlist-control mt-auto">

    <div class="watchlist-select-wrapper">

        <select
            name="mark"
            id="movie-status-{{ $movie->id }}"
            class="form-control mark watchlist-select"
            data-movie-id="{{ $movie->id }}"
            data-movie-name="{{ $movie->name }}"
            data-movie-image="{{ $movie->image->original ?? '' }}"
            data-movie-genres="{{ json_encode($movie->genres ?? []) }}"
            data-saved-status="{{ $savedMovie->movie_type_id ?? '' }}"
            aria-label="Watchlist status for {{ $movie->name }}"
        >

            <option value=""
                {{ $savedMovie ? '' : 'selected' }}>
                + Add to my watchlist
            </option>

            @foreach ($movieType as $mt)
                <option
                    value="{{ $mt->id }}"
                    {{ $savedMovie && $savedMovie->movie_type_id == $mt->id ? 'selected' : '' }}
                >
                    {{ $mt->type }}
                </option>
            @endforeach

        </select>

        <span class="watchlist-arrow">
            <i class="fas fa-chevron-down"></i>
        </span>

    </div>

    <small class="watchlist-message" aria-live="polite"></small>

</div>
