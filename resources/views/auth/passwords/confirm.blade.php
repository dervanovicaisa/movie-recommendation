```blade
@extends('layouts.app')

@section('title', 'Confirm Password | TRACKMOVIE')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center align-items-center" style="min-height: 65vh;">
        <div class="col-md-8 col-lg-6">

            <div class="card border-0 shadow-lg text-white"
                 style="background: linear-gradient(145deg, #171b35, #101326); border-radius: 15px;">

                <div class="card-body p-4 p-md-5">

                    <div class="text-center mb-4">
                        <i class="fas fa-lock"
                           style="font-size: 50px; color: #8b5cf6;"></i>

                        <h3 class="font-weight-bold mt-3 mb-2">
                            Confirm Password
                        </h3>

                        <p class="text-muted mb-0">
                            Please confirm your password before continuing.
                        </p>
                    </div>

                    <form method="POST" action="{{ route('password.confirm') }}">
                        @csrf

                        <div class="form-group">
                            <label for="password" class="font-weight-bold">
                                Password
                            </label>

                            <input
                                id="password"
                                type="password"
                                class="form-control bg-dark text-white border-secondary @error('password') is-invalid @enderror"
                                name="password"
                                required
                                autocomplete="current-password"
                                autofocus
                            >

                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <button type="submit"
                                class="btn btn-primary btn-block font-weight-bold py-2">
                            <i class="fas fa-check-circle mr-2"></i>
                            Confirm Password
                        </button>

                        @if (Route::has('password.request'))
                            <div class="text-center mt-3">
                                <a href="{{ route('password.request') }}"
                                   class="text-info">
                                    Forgot Your Password?
                                </a>
                            </div>
                        @endif
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
```