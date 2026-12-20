
@extends('layouts.app')

@section('title', 'Recommendations | TRACKMOVIE')

@section('content')

<div class="container py-5 recommendations-page">

    <div class="recommendations-header mb-5">

        <span class="recommendations-label">
            <i class="fas fa-magic mr-2"></i>
            PERSONALIZED FOR YOU
        </span>

        <h2 class="mt-3 mb-2">Movie Recommendations</h2>

        <p>
            Discover new series based on your watchlist and similar interests.
        </p>

    </div>

    <div class="row">

        @forelse ($movies_alike as $movie)

            <div class="col-6 col-md-4 col-lg-3 mb-4 d-flex">

                <div class="card movie-card h-100 shadow-sm">

                    <div class="movie-poster-wrapper">

                        <a href="{{ route('movie.show', $movie->tvmaze_id) }}">

                            @if ($movie->cover_photo)

                                <img
                                    src="{{ $movie->cover_photo }}"
                                    class="card-img-top movie-poster"
                                    alt="{{ $movie->movie_name }}"
                                    loading="lazy"
                                >

                            @else

                                <div class="movie-no-image">
                                    <i class="fas fa-film"></i>
                                    <span>No image available</span>
                                </div>

                            @endif

                        </a>

                        <span class="recommendation-badge">
                            <i class="fas fa-star mr-1"></i>
                            {{ number_format(($movie->recommendation_score ?? 0) * 100, 1) }}%
                        </span>

                    </div>

                    <div class="card-body d-flex flex-column">

                        <h5 class="card-title movie-title">
                            {{ $movie->movie_name }}
                        </h5>

                        <p class="recommendation-description">
                            Recommended based on your interests and genres.
                        </p>

                        <div class="mt-auto">

                            <a
                                href="{{ route('movie.show', $movie->tvmaze_id) }}"
                                class="btn btn-primary btn-block btn-sm"
                            >
                                <i class="fas fa-info-circle mr-1"></i>
                                View Details
                            </a>

                        </div>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">

                <div class="recommendations-empty text-center py-5 px-3">

                    <i class="fas fa-film empty-icon"></i>

                    <h4 class="mt-4">
                        No recommendations available yet
                    </h4>

                    <p>
                        Add more series to your watchlist so we can learn your preferences.
                    </p>

                    <a href="{{ route('home') }}" class="btn btn-primary mt-3">
                        <i class="fas fa-compass mr-1"></i>
                        Explore Series
                    </a>

                </div>

            </div>

        @endforelse

    </div>

</div>

@endsection
