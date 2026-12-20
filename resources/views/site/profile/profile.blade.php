@extends('layouts.app')

@section('title', 'My Profile | TRACKMOVIE')

@section('content')

<div class="container py-5">

    {{-- PROFILE HEADER --}}
    <div class="profile-header text-center mb-5">
        <div class="profile-avatar mb-3">
            <i class="fas fa-user"></i>
        </div>

        <h2 class="font-weight-bold">{{ $user->name }}</h2>
        <p class="text-muted">{{ $user->email }}</p>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-danger mt-3">
                <i class="fas fa-sign-out-alt mr-2"></i>
                Logout
            </button>
        </form>
    </div>

    {{-- RECENTLY ADDED --}}
    <div class="recently-added">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="font-weight-bold mb-0">Recently Added</h3>
            <span class="text-muted">{{ $watchlists->count() }} movies</span>
        </div>

        <div class="row">
            @forelse ($watchlists as $item)
                <div class="col-6 col-md-4 col-lg-3 mb-4">
                    <div class="profile-movie-card h-100">

                        @if ($item->cover_photo)
                            <img
                                src="{{ $item->cover_photo }}"
                                alt="{{ $item->movie_name }}"
                                class="profile-movie-poster"
                                loading="lazy">
                        @else
                            <div class="profile-no-poster">
                                <i class="fas fa-film"></i>
                                <span>No image available</span>
                            </div>
                        @endif

                        <div class="profile-movie-info">
                            <h5>{{ $item->movie_name }}</h5>
                        </div>

                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="profile-empty text-center py-5">
                        <i class="fas fa-film mb-3"></i>
                        <h5>Your watchlist is empty</h5>
                        <p class="text-muted">
                            Start adding movies to see them here.
                        </p>
                        <a href="{{ route('home') }}" class="btn btn-primary">
                            Explore Movies
                        </a>
                    </div>
                </div>
            @endforelse
        </div>
    </div>

</div>

@endsection
