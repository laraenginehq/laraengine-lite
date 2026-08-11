@extends('layouts.app')

@section('title', 'Dashboard | '.config('laraengine.app_name'))

@section('content')
    <div class="soft-card">
        <span class="eyebrow">Authenticated area</span>
        <h1 class="h3 mb-3">You're logged in, {{ auth()->user()->name }}.</h1>
        <p class="text-secondary mb-0">This is the whole authenticated area in the Lite template - one route, one view, behind <code>auth</code>, <code>verified</code>, and <code>user.active</code> middleware. Build whatever your product needs from here.</p>
    </div>
@endsection
