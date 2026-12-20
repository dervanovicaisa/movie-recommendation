@extends('layouts.app')

@section('title', 'My Watchlist | TRACKMOVIE')

@section('content')
<div class="container py-5">

    {{-- Page header --}}
    <div class="watchlist-header mb-5">
        <h2 class="font-weight-bold text-white">
            <i class="fas fa-bookmark mr-2"></i>
            My Watchlist
        </h2>
        <p class="text-muted">
            Keep track of movies you watched and movies you want to see.
        </p>
    </div>

    {{-- Success message --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}

            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @php
        $categories = [
            1 => ['title' => 'Watched', 'icon' => 'fa-check-circle'],
            2 => ['title' => 'Not Finished', 'icon' => 'fa-pause-circle'],
            3 => ['title' => 'Want to Watch', 'icon' => 'fa-bookmark'],
            4 => ['title' => 'Watching', 'icon' => 'fa-play-circle'],
        ];
    @endphp

    @foreach ($categories as $typeId => $category)

        @php
            $categoryMovies = $watchlists->where('movie_type_id', $typeId);
        @endphp

        <section class="watchlist-section mb-5">

            {{-- Category heading --}}
            <div class="watchlist-section-header">
                <h4>
                    <i class="fas {{ $category['icon'] }} mr-2"></i>
                    {{ $category['title'] }}
                </h4>

                <span class="watchlist-count">
                    {{ $categoryMovies->count() }}
                    {{ $categoryMovies->count() === 1 ? 'movie' : 'movies' }}
                </span>
            </div>

            <div class="row">

                @forelse ($categoryMovies as $watchlist)

                    <div class="col-6 col-md-4 col-lg-3 mb-4">
                        <div class="watchlist-card h-100">

                            {{-- Movie poster --}}
                            <div class="watchlist-poster-wrapper">

                                @if ($watchlist->cover_photo)
                                    <img
                                        src="{{ $watchlist->cover_photo }}"
                                        alt="{{ $watchlist->movie_name }}"
                                        class="watchlist-poster"
                                        loading="lazy"
                                    >
                                @else
                                    <div class="watchlist-no-poster">
                                        <i class="fas fa-film"></i>
                                        <span>No image available</span>
                                    </div>
                                @endif

                            </div>

                            {{-- Movie information --}}
                            <div class="watchlist-card-body">

                                <h5 class="watchlist-movie-title">
                                    {{ $watchlist->movie_name }}
                                </h5>

                                @if ($watchlist->gender)
                                    <p class="watchlist-genre">
                                        {{ $watchlist->gender }}
                                    </p>
                                @endif

                                <form
                                    method="POST"
                                    action="{{ route('movie.destroy', $watchlist->id) }}"
                                    onsubmit="return confirm('Are you sure you want to remove this movie from your watchlist?');"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn btn-outline-danger btn-sm btn-block"
                                        aria-label="Remove {{ $watchlist->movie_name }} from watchlist"
                                    >
                                        <i class="fas fa-trash-alt mr-1"></i>
                                        Remove
                                    </button>
                                </form>

                            </div>
                        </div>
                    </div>

                @empty

                    <div class="col-12">
                        <div class="watchlist-empty">
                            <i class="fas fa-film"></i>
                            <p>No movies in this category yet.</p>
                        </div>
                    </div>

                @endforelse

            </div>
        </section>

    @endforeach

</div>
@endsection
