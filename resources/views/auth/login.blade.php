
@extends('layouts.app')

@section('title', 'Login | TRACKMOVIE')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center align-items-center" style="min-height: 75vh;">

        <div class="col-lg-10">
            <div class="card border-0 shadow-lg overflow-hidden">
                <div class="row no-gutters">

                    {{-- Login forma --}}
                    <div class="col-md-6 bg-white p-4 p-md-5">
                        <div class="mb-4">
                            <h2 class="font-weight-bold text-dark">Welcome Back!</h2>
                            <p class="text-muted">Sign in to continue to TRACKMOVIE.</p>
                        </div>

                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <div class="form-group">
                                <label for="email" class="font-weight-bold">Email address</label>
                                <input
                                    id="email"
                                    type="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    name="email"
                                    value="{{ old('email') }}"
                                    placeholder="Enter your email"
                                    required
                                    autocomplete="email"
                                    autofocus
                                >

                                @error('email')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="password" class="font-weight-bold">Password</label>
                                <input
                                    id="password"
                                    type="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    name="password"
                                    placeholder="Enter your password"
                                    required
                                    autocomplete="current-password"
                                >

                                @error('password')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            @if (Route::has('password.request'))
                                <div class="text-right mb-4">
                                    <a href="{{ route('password.request') }}"
                                       class="text-primary small">
                                        Forgot password?
                                    </a>
                                </div>
                            @endif

                            <button type="submit" class="btn btn-primary btn-block py-2 font-weight-bold">
                                Sign In
                            </button>
                        </form>
                    </div>

                    {{-- Desna strana --}}
                    <div class="col-md-6 d-flex align-items-center justify-content-center text-center p-5"
                         style="background: linear-gradient(135deg, #171b35, #4f46e5);">

                        <div class="text-white">
                            <h2 class="font-weight-bold mb-3">New here?</h2>

                            <p class="mb-4">
                                Join TRACKMOVIE and discover new movies,
                                explore stories and track your favourite films.
                            </p>

                            <a href="{{ route('register') }}"
                               class="btn btn-outline-light px-5 py-2 font-weight-bold">
                                Sign Up
                            </a>
                        </div>

                    </div>

                </div>
            </div>
        </div>

    </div>
</div>
@endsection
