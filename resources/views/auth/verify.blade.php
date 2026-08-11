@extends('layouts.app')

@section('title', 'Verify Email | '.config('laraengine.app_name'))

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body border-bottom bg-light text-center py-4">
                    <a href="{{ route('landing') }}" class="d-inline-flex align-items-center text-decoration-none fw-semibold">
                        {{ config('laraengine.app_name') }}
                    </a>
                </div>
                <div class="card-header">{{ __('Verify your email address') }}</div>

                <div class="card-body">
                    @if (session('resent'))
                        <div class="alert alert-success" role="alert">
                            {{ __('A fresh verification link has been sent to your email address.') }}
                        </div>
                    @endif

                    <p>{{ __('Before proceeding, please check your email for a verification link.') }}</p>
                    <p class="mb-0">{{ __('If you did not receive the email') }},
                    <form class="d-inline" method="POST" action="{{ route('verification.resend') }}">
                        @csrf
                        <button type="submit" class="btn btn-link p-0 m-0 align-baseline">{{ __('click here to request another') }}</button>.
                    </form>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
