
@extends('layouts.app')

@section('title', 'Register | TRACKMOVIE')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center align-items-center" style="min-height: 75vh;">

        <div class="col-lg-10">
            <div class="card border-0 shadow-lg overflow-hidden">
                <div class="row no-gutters">

                    {{-- Lijeva strana --}}
                    <div class="col-md-6 d-flex align-items-center justify-content-center text-center p-5 login-side">

                        <div class="text-white">
                            <h2 class="font-weight-bold mb-3">One of us?</h2>

                            <p class="mb-4">
                                If you already have an account, just sign in.
                                We've missed you!
                            </p>

                            <a href="{{ route('login') }}"
                               class="btn btn-outline-light px-5 py-2 font-weight-bold">
                                Sign In
                            </a>
                        </div>

                    </div>

                    {{-- Register forma --}}
                    <div class="col-md-6 bg-white p-4 p-md-5">

                        <div class="mb-4">
                            <h2 class="font-weight-bold text-dark">Create Account</h2>
                            <p class="text-muted">Join TRACKMOVIE and start tracking your movies.</p>
                        </div>

                        <form method="POST" action="{{ route('register') }}">
                            @csrf

                            <div class="form-group">
                                <label for="name" class="font-weight-bold">Name</label>

                                <input
                                    id="name"
                                    type="text"
                                    class="form-control @error('name') is-invalid @enderror"
                                    name="name"
                                    value="{{ old('name') }}"
                                    placeholder="Enter your name"
                                    required
                                    autocomplete="name"
                                    autofocus
                                >

                                @error('name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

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
                                    placeholder="Create a password"
                                    required
                                    autocomplete="new-password"
                                >

                                @error('password')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="password-confirm" class="font-weight-bold">
                                    Confirm Password
                                </label>

                                <input
                                    id="password-confirm"
                                    type="password"
                                    class="form-control"
                                    name="password_confirmation"
                                    placeholder="Repeat your password"
                                    required
                                    autocomplete="new-password"
                                >
                            </div>

                            <button type="submit"
                                    class="btn btn-primary btn-block py-2 font-weight-bold">
                                Create Account
                            </button>

                        </form>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>
@endsection
