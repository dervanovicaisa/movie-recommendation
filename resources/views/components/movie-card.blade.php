
@props(['movie', 'savedMovie', 'movieType'])

@php
    $status = $savedMovie->movie_type_id ?? null;

    $statusConfig = [
        1 => [
            'label' => 'TO WATCH',
            'class' => 'movie-status-towatch',
            'icon' => 'fa-clock'
        ],
        2 => [
            'label' => 'WATCHING',
            'class' => 'movie-status-watching',
            'icon' => 'fa-play-circle'
        ],
        3 => [
            'label' => 'WATCHED',
            'class' => 'movie-status-watched',
            'icon' => 'fa-check-circle'
        ],
        4 => [
            'label' => 'FAVORITE',
            'class' => 'movie-status-favorite',
            'icon' => 'fa-heart'
        ],
    ];

    $currentStatus = $statusConfig[$status] ?? null;
@endphp

<div class="col-6 col-md-4 col-lg-3 mb-4 movie_id movies"
     data-movie-id="{{ $movie->id }}">

    <div class="card movie-card h-100 {{ $currentStatus['class'] ?? 'movie-not-added' }}">

        <div class="movie-poster-wrapper">

            <a href="{{ route('movie.show', $movie->id) }}">
                @if ($movie->image)
                    <img
                        src="{{ $movie->image->original }}"
                        class="card-img-top movie-poster"
                        alt="{{ $movie->name }}"
                        loading="lazy"
                    >
                @else
                    <div class="movie-no-image">
                        <i class="fas fa-film"></i>
                        <span>No image available</span>
                    </div>
                @endif
            </a>

            @if ($currentStatus)
                <span class="movie-status-badge {{ $currentStatus['class'] }}">
                    <i class="fas {{ $currentStatus['icon'] }}"></i>
                    {{ $currentStatus['label'] }}
                </span>
            @else
                <span class="movie-status-badge movie-status-none">
                    <i class="fas fa-plus-circle"></i>
                    NOT ADDED
                </span>
            @endif

        </div>

        <div class="card-body d-flex flex-column">

            <h5 class="card-title movie-title">
                {{ $movie->name }}
            </h5>

            <div class="movie-genres mb-3">
                @forelse ($movie->genres ?? [] as $genre)
                    <span class="badge badge-info mr-1 mb-1">
                        {{ $genre }}
                    </span>
                @empty
                    <span class="text-muted small">No genres available</span>
                @endforelse
            </div>

            <div class="mt-auto">

                <x-watchlist-status
                    :movie="$movie"
                    :saved-movie="$savedMovie"
                    :movie-type="$movieType"
                />

                <a href="{{ route('movie.show', $movie->id) }}"
                   class="btn btn-primary btn-block btn-sm mt-3">
                    <i class="fas fa-info-circle mr-1"></i>
                    View Details
                </a>

            </div>

        </div>
    </div>
</div>
