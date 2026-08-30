@extends('layouts.app')

@section('title', 'Dashboard | '.config('laraengine.app_name'))

@section('content')
    <div class="soft-card mb-4">
        <span class="eyebrow">Authenticated area</span>
        <h1 class="h3 mb-2">Welcome back, {{ $user->name }}.</h1>
        <p class="text-secondary mb-0">
            This dashboard is the entire authenticated area in the Lite kit &mdash; two routes on
            <code>App\Http\Controllers\AccountController</code>, behind the <code>auth</code>,
            <code>verified</code>, and <code>user.active</code> middleware. Everything below is a
            worked example of a pattern that ships with the kit; replace it with whatever your
            product needs.
        </p>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="soft-card h-100">
                <div class="mkt-icon mkt-icon--accent">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"></circle><path d="M4 21c0-4.4 3.6-8 8-8s8 3.6 8 8"></path></svg>
                </div>
                <div class="mkt-eyebrow mkt-eyebrow--accent">Your account</div>
                <h2 class="h5 mb-3">Profile &amp; status</h2>
                <dl class="detail-grid mb-0">
                    <div>
                        <dt class="label-muted">Name</dt>
                        <dd class="mb-0">{{ $user->name }}</dd>
                    </div>
                    <div>
                        <dt class="label-muted">Email</dt>
                        <dd class="mb-0">{{ $user->email }}</dd>
                    </div>
                    <div>
                        <dt class="label-muted">Email verified</dt>
                        <dd class="mb-0">
                            @if($user->hasVerifiedEmail())
                                <span class="badge text-bg-success">Verified</span>
                                <span class="text-secondary small d-block mt-1">{{ $user->email_verified_at->toDayDateTimeString() }}</span>
                            @else
                                <span class="badge text-bg-warning">Unverified</span>
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="label-muted">Member since</dt>
                        <dd class="mb-0">{{ $user->created_at->toFormattedDateString() }}</dd>
                    </div>
                    <div>
                        <dt class="label-muted">Account state</dt>
                        <dd class="mb-0"><span class="badge text-bg-success">Active</span></dd>
                    </div>
                </dl>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="soft-card h-100">
                <div class="mkt-icon mkt-icon--warm">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12h4l2 6 4-14 2 6h4"></path></svg>
                </div>
                <div class="mkt-eyebrow mkt-eyebrow--warm">Under the hood</div>
                <h2 class="h5 mb-3">System heartbeats</h2>
                <p class="text-secondary small">
                    The queue worker and scheduler each refresh a cache key as they run;
                    <code>App\Support\SystemHeartbeat</code> reads them back so you have a real
                    &ldquo;is it actually running?&rdquo; signal. A queue worker
                    (<code>composer run dev</code> starts one) turns the first healthy;
                    <code>php artisan schedule:work</code> turns the second.
                </p>
                <ul class="list-group list-group-flush">
                    @foreach($heartbeats as $heartbeat)
                        <li class="list-group-item d-flex justify-content-between align-items-center bg-transparent px-0">
                            <span>
                                <span class="fw-semibold">{{ $heartbeat->label }}</span>
                                <span class="d-block text-secondary small">
                                    @if($heartbeat->hasBeenSeen())
                                        last seen {{ $heartbeat->lastSeenAt->diffForHumans() }}
                                    @else
                                        no signal recorded yet
                                    @endif
                                </span>
                            </span>
                            <span class="badge @class([
                                'text-bg-success' => $heartbeat->status() === 'healthy',
                                'text-bg-danger' => $heartbeat->status() === 'stale',
                                'text-bg-secondary' => $heartbeat->status() === 'unknown',
                            ])">{{ ucfirst($heartbeat->status()) }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    <div class="soft-card mkt-card--tint-warm mt-4">
        <div class="mkt-eyebrow mkt-eyebrow--warm">Danger zone</div>
        <h2 class="h5 mb-2">Deactivate this account</h2>
        <p class="text-secondary mb-3">
            Sets <code>is_active</code> to <code>false</code>, stamps <code>deactivated_at</code>, and
            signs you out. The <code>EnsureUserIsActive</code> middleware then blocks any lingering
            session, and <code>LoginController</code> refuses the credentials until an administrator
            reactivates the account. This is the self-service trigger for a flag the kit already
            enforces everywhere else.
        </p>
        <form method="POST" action="{{ route('account.deactivate') }}" onsubmit="return confirm('Deactivate your account? You will be signed out and cannot sign back in until support reactivates it.');">
            @csrf
            <div class="form-check mb-3">
                <input class="form-check-input @error('confirm') is-invalid @enderror" type="checkbox" name="confirm" value="1" id="confirm-deactivate" required>
                <label class="form-check-label" for="confirm-deactivate">
                    I understand this signs me out and locks me out until support reactivates the account.
                </label>
                @error('confirm')
                    <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>
            <button type="submit" class="btn btn-outline-danger">Deactivate my account</button>
        </form>
    </div>
@endsection
