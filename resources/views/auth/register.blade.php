@extends('layouts.app')

@section('title', 'Register | '.config('laraengine.app_name'))

@section('content')
<div class="row g-4 align-items-stretch justify-content-center">
    <div class="col-lg-5 d-none d-lg-flex">
        <div class="soft-card mkt-card--tint-warm h-100 d-flex flex-column justify-content-center">
            <div class="mkt-icon mkt-icon--warm">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"></circle><polyline points="8 12.5 11 15.5 16 9"></polyline></svg>
            </div>
            <div class="mkt-eyebrow mkt-eyebrow--warm">Free forever, no card required</div>
            <h1 class="h3 mb-3">Standard Laravel auth, ready to build on.</h1>
            <p class="text-secondary mb-4">Registration, email verification, password reset, and account deactivation are already wired up - including a honeypot-based abandoned-signup capture pattern you can see fire below before the form even submits.</p>
            <p class="small text-secondary mb-0">Already have an account? <a href="{{ route('login') }}">Log in</a>.</p>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="soft-card h-100">
            <span class="eyebrow">Create your account</span>
            <h1 class="h4 mb-3">Get free access</h1>

            <form method="POST" action="{{ route('register') }}" id="register-form" novalidate>
                @csrf
                <input type="hidden" name="signup_source" value="{{ old('signup_source', request('source', request('utm_source', 'website'))) }}">

                <div aria-hidden="true" style="position:absolute;left:-10000px;top:auto;width:1px;height:1px;overflow:hidden;">
                    <label for="company_website">Company website</label>
                    <input id="company_website" type="text" name="company_website" value="{{ old('company_website') }}" tabindex="-1" autocomplete="off">

                    <label for="marketing_opt_in">Marketing opt-in</label>
                    <input id="marketing_opt_in" type="checkbox" name="marketing_opt_in" value="1" tabindex="-1">
                </div>

                <div class="mb-3">
                    <label for="name" class="form-label">{{ __('Name') }}</label>
                    <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>
                    @error('name')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">{{ __('Email Address') }}</label>
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">
                    @error('email')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">{{ __('Password') }}</label>
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">
                    @error('password')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password-confirm" class="form-label">{{ __('Confirm Password') }}</label>
                    <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                </div>

                <button type="submit" class="btn btn-dark w-100 mb-2">{{ __('Create my free account') }}</button>
                <p class="small text-secondary text-center mb-0">Free forever. No credit card required.</p>
            </form>
        </div>
    </div>
</div>

<script>
    (function () {
        var name = document.getElementById('name');
        var email = document.getElementById('email');
        var reported = false;

        function reportPartialSignup() {
            if (reported || !name.value || !email.checkValidity()) {
                return;
            }

            reported = true;
            var csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            fetch('{{ route('partial-signups.store') }}', {
                method: 'POST',
                keepalive: true,
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    name: name.value,
                    email: email.value,
                    signup_source: document.querySelector('input[name="signup_source"]').value,
                    company_website: document.getElementById('company_website').value,
                }),
            }).catch(function () {});
        }

        email.addEventListener('blur', reportPartialSignup);
    })();
</script>
@endsection
