
@extends('layouts.app')

@section('title', 'Welcome | TRACKMOVIE')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/home.css') }}">
@endpush

@section('content')

<div class="home-screen">

    <!-- INTRO SCREEN -->
    <div class="intro" id="movieIntro">

        <div class="half top">
            <img src="https://wallpapercave.com/wp/wp7301170.jpg"
                 alt="Movie background">
        </div>

        <div class="half bottom">
            <img src="https://wallpapercave.com/wp/wp7301170.jpg"
                 alt="Movie background">
        </div>

        <div class="overlay"></div>

        <div class="button-line left"></div>
        <div class="button-line right"></div>

        <button class="super-button" id="moviesButton">
            MOVIES
        </button>

    </div>

    <!-- WELCOME SCREEN -->
    <section class="welcome-content" id="welcomeContent">

        <div class="welcome-box">

            <div class="welcome-logo">
                TRACK <span>MOVIE</span>
            </div>

            <h1>
                Your Movie.<br>
                Your <span>World.</span>
            </h1>

            <p>
                Discover tv shows, explore new stories and keep track
                of your favorite films.
                Start your movie journey today.
            </p>

            <div class="auth-buttons">

                @guest
                    <a href="{{ route('login') }}"
                       class="auth-btn login-btn">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                       class="auth-btn register-btn">
                        Sign Up
                    </a>
                @else
                    <a href="{{ route('movie.explore') }}"
                       class="auth-btn login-btn">
                        Explore Movies
                    </a>

                    <a href="{{ route('movie.store') }}"
                       class="auth-btn register-btn">
                        My Watchlist
                    </a>
                @endguest

            </div>

        </div>

    </section>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const intro = document.getElementById('movieIntro');
    const welcome = document.getElementById('welcomeContent');
    const button = document.getElementById('moviesButton');

    if (!intro || !welcome || !button) return;

    button.addEventListener('click', function () {

        intro.classList.add('active');
        welcome.classList.add('active');

        button.disabled = true;

    });

});
</script>
@endpush
