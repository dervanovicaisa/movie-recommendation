@extends('layouts.app')

@section('title', 'Explore Movies | TRACKMOVIE')

@section('content')

<div class="container py-5">

    {{-- Search --}}
    <x-search-bar />

    {{-- Movies --}}
    <div id="movie-list" class="row">

        @forelse ($movies as $movie)

            @php
                $matchingMovies = $watchlists->filter(function ($item) use ($movie) {
                    return $item->tvmaze_id == $movie->id
                        || (
                            $item->tvmaze_id === null
                            && $item->movie_name === $movie->name
                            && $item->cover_photo === ($movie->image->original ?? null)
                        );
                });

                $savedMovie = $matchingMovies->count() === 1
                    ? $matchingMovies->first()
                    : null;
            @endphp

            <x-movie-card
                :movie="$movie"
                :saved-movie="$savedMovie"
                :movie-type="$movie_type"
            />

        @empty

            <div class="col-12">
                <div class="alert alert-secondary text-center">
                    No movies found.
                </div>
            </div>

        @endforelse

    </div>

    {{-- Infinite scroll --}}
    <div id="movie-scroll-sentinel" aria-hidden="true"></div>

    <p id="movie-load-status"
       class="text-center text-muted py-3"
       role="status"
       aria-live="polite">
    </p>

    {{-- Pagination --}}
    <x-pagination
        :page="$page"
        :movies="$movies"
        :has-next-page="$hasNextPage"
    />

</div>

@endsection

@push('scripts')
    <script src="{{ asset('assets/js/storeMovieAjax.js') }}"></script>
    <script src="{{ asset('assets/js/infiniteMovies.js') }}"></script>
    <script src="{{ asset('assets/js/search.js') }}"></script>
@endpush