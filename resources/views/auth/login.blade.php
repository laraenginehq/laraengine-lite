@extends('layouts.app')

@section('title', 'Login | '.config('laraengine.app_name'))

@section('content')
<div class="row g-4 align-items-stretch justify-content-center">
    <div class="col-lg-5 d-none d-lg-flex">
        <div class="soft-card mkt-card--dark h-100 d-flex flex-column justify-content-center">
            <div class="mkt-icon mkt-icon--on-dark">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"></circle><polyline points="12 7 12 12 15.5 14"></polyline></svg>
            </div>
            <div class="mkt-eyebrow mkt-eyebrow--accent">Welcome back</div>
            <h1 class="h3 mb-3">Pick up where you left off.</h1>
            <p class="mb-4">This login screen, the honeypot-protected registration form, and the Bootstrap shell around them are all yours to build on.</p>
            <ul class="list-unstyled d-grid gap-3 mb-0">
                <li class="d-flex gap-2"><span class="fw-semibold">&#8226;</span><span>Email verification and password reset already wired up.</span></li>
                <li class="d-flex gap-2"><span class="fw-semibold">&#8226;</span><span>Account deactivation support built into the auth flow.</span></li>
                <li class="d-flex gap-2"><span class="fw-semibold">&#8226;</span><span>No card required - this whole template is free.</span></li>
            </ul>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="soft-card h-100">
            <span class="eyebrow">Login</span>
            <h1 class="h4 mb-4">Log in to your account</h1>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">{{ __('Email Address') }}</label>
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                    @error('email')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">{{ __('Password') }}</label>
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
                    @error('password')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="mb-3 d-flex justify-content-between align-items-center">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label" for="remember">{{ __('Remember Me') }}</label>
                    </div>
                    @if (Route::has('password.request'))
                        <a class="small" href="{{ route('password.request') }}">{{ __('Forgot Your Password?') }}</a>
                    @endif
                </div>

                <button type="submit" class="btn btn-dark w-100 mb-3">{{ __('Log in') }}</button>

                <p class="small text-secondary text-center mb-0">
                    New to {{ config('laraengine.app_name') }}? <a href="{{ route('register') }}">Create a free account</a>
                </p>
            </form>
        </div>
    </div>
</div>
@endsection
