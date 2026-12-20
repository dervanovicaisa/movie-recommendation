@extends('layouts.app')

@section('title', 'Reset Password | TRACKMOVIE')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center align-items-center" style="min-height: 65vh;">
        <div class="col-md-8 col-lg-6">

            <div class="card border-0 shadow-lg text-white"
                 style="background: linear-gradient(145deg, #171b35, #101326); border-radius: 15px;">

                <div class="card-body p-4 p-md-5">

                    <div class="text-center mb-4">
                        <i class="fas fa-unlock-alt"
                           style="font-size: 50px; color: #8b5cf6;"></i>

                        <h3 class="font-weight-bold mt-3 mb-2">
                            Reset Password
                        </h3>

                        <p class="text-muted mb-0">
                            Create a new password for your TRACKMOVIE account.
                        </p>
                    </div>

                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf

                        <input type="hidden" name="token" value="{{ $token }}">

                        <div class="form-group">
                            <label for="email" class="font-weight-bold">
                                E-Mail Address
                            </label>

                            <input
                                id="email"
                                type="email"
                                class="form-control bg-dark text-white border-secondary @error('email') is-invalid @enderror"
                                name="email"
                                value="{{ $email ?? old('email') }}"
                                placeholder="Enter your email address"
                                required
                                autocomplete="email"
                                autofocus
                            >

                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="password" class="font-weight-bold">
                                New Password
                            </label>

                            <input
                                id="password"
                                type="password"
                                class="form-control bg-dark text-white border-secondary @error('password') is-invalid @enderror"
                                name="password"
                                placeholder="Enter new password"
                                required
                                autocomplete="new-password"
                            >

                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="password-confirm" class="font-weight-bold">
                                Confirm New Password
                            </label>

                            <input
                                id="password-confirm"
                                type="password"
                                class="form-control bg-dark text-white border-secondary"
                                name="password_confirmation"
                                placeholder="Confirm new password"
                                required
                                autocomplete="new-password"
                            >
                        </div>

                        <button type="submit"
                                class="btn btn-primary btn-block font-weight-bold py-2">
                            <i class="fas fa-sync-alt mr-2"></i>
                            Reset Password
                        </button>

                        <div class="text-center mt-4">
                            <a href="{{ route('login') }}" class="text-info">
                                <i class="fas fa-arrow-left mr-1"></i>
                                Back to Login
                            </a>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
