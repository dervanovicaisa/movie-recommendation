@extends('layouts.app')

@section('title', 'Verify Email | TRACKMOVIE')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center align-items-center" style="min-height: 65vh;">
        <div class="col-md-8 col-lg-6">

            <div class="card border-0 shadow-lg text-white"
                 style="background: linear-gradient(145deg, #171b35, #101326); border-radius: 15px;">

                <div class="card-body p-4 p-md-5 text-center">

                    <div class="mb-4">
                        <i class="fas fa-envelope-open-text"
                           style="font-size: 55px; color: #8b5cf6;"></i>
                    </div>

                    <h3 class="font-weight-bold mb-3">
                        Verify Your Email
                    </h3>

                    <p class="text-muted mb-4">
                        Before proceeding, please check your email for a verification link.
                        You need to verify your email address to continue using TRACKMOVIE.
                    </p>

                    @if (session('resent'))
                        <div class="alert alert-success text-left" role="alert">
                            <i class="fas fa-check-circle mr-2"></i>
                            A fresh verification link has been sent to your email address.
                        </div>
                    @endif

                    @if ($errors->has('email'))
                        <div class="alert alert-danger text-left" role="alert">
                            {{ $errors->first('email') }}
                        </div>
                    @endif

                    <p class="text-muted mb-2">
                        Didn't receive the email?
                    </p>

                    <form method="POST" action="{{ route('verification.resend') }}">
                        @csrf

                        <button type="submit" class="btn btn-primary btn-block font-weight-bold py-2">
                            <i class="fas fa-paper-plane mr-2"></i>
                            Resend Verification Email
                        </button>
                    </form>

                    <div class="mt-4">
                        <small class="text-muted">
                            Please also check your spam or junk folder.
                        </small>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
