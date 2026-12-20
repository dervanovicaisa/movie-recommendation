@extends('layouts.app')

@section('title', ($movie_details->name ?? 'Movie Details') . ' | TRACKMOVIE')

@section('content')
<div class="container py-5">

    <div class="movie-details-card">

        <div class="row">

            {{-- Movie poster --}}
            <div class="col-md-4 text-center mb-4 mb-md-0">
                @if (!empty($movie_details->image->original))
                    <img
                        src="{{ $movie_details->image->original }}"
                        alt="{{ $movie_details->name }}"
                        class="img-fluid movie-details-poster"
                    >
                @else
                    <div class="movie-details-no-image">
                        <i class="fas fa-film"></i>
                        <p>No image available</p>
                    </div>
                @endif
            </div>

            {{-- Movie information --}}
            <div class="col-md-8">

                <h2 class="movie-details-title">
                    {{ $movie_details->name }}
                </h2>

                <div class="movie-info-item">
                    <span class="movie-info-label">Language</span>
                    <span>{{ $movie_details->language ?? 'Not available' }}</span>
                </div>

                <div class="movie-info-item">
                    <span class="movie-info-label">Genre</span>

                    <div class="movie-genres">
                        @forelse ($movie_details->genres ?? [] as $genre)
                            <span class="badge badge-info mr-1 mb-1">
                                {{ $genre }}
                            </span>
                        @empty
                            <span class="text-muted">Not available</span>
                        @endforelse
                    </div>
                </div>

                <div class="movie-info-item">
                    <span class="movie-info-label">Premiered</span>
                    <span>{{ $movie_details->premiered ?? 'Not available' }}</span>
                </div>

                <div class="movie-info-item">
                    <span class="movie-info-label">Rating</span>

                    @if (!empty($movie_details->rating->average))
                        <span class="movie-rating">
                            <i class="fas fa-star mr-1"></i>
                            {{ $movie_details->rating->average }}/10
                        </span>
                    @else
                        <span class="text-muted">Not rated</span>
                    @endif
                </div>

            </div>
        </div>

        {{-- Movie plot --}}
        <div class="movie-plot mt-4">
            <h4>
                <i class="fas fa-align-left mr-2"></i>
                Plot
            </h4>

            <div class="movie-plot-text">
                {!! $movie_details->summary ?? 'No plot available.' !!}
            </div>
        </div>

        <div class="mt-4">
            <a href="{{ url()->previous() }}" class="btn btn-outline-info">
                <i class="fas fa-arrow-left mr-2"></i>
                Back
            </a>
        </div>

    </div>

</div>
@endsection
