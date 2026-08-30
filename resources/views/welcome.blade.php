@extends('layouts.app')

@section('title', config('laraengine.app_name').' - A Free Laravel 13 Starter Kit')
@section('meta_description', config('laraengine.app_name').' is a free Laravel 13 starter kit: Bootstrap auth scaffolding, a custom UI shell, honeypot signup protection, and a queue-worker heartbeat pattern, ready to build on.')
@section('canonical', route('landing'))
@section('footer_seo_phrase', 'A free Laravel 13 + Bootstrap starter kit with auth scaffolding built in.')
@section('structured_data')
    <script type="application/ld+json">
        {
            "@@context": "https://schema.org",
            "@type": "SoftwareApplication",
            "name": "{{ config('laraengine.app_name') }}",
            "applicationCategory": "DeveloperApplication",
            "operatingSystem": "Web",
            "description": "Free Laravel 13 starter kit with Bootstrap auth scaffolding and a custom UI shell.",
            "url": "{{ route('landing') }}",
            "offers": {
                "@type": "Offer",
                "price": "0",
                "priceCurrency": "USD"
            }
        }
    </script>
@endsection

@section('content')
    <section class="hero-banner hero-banner--welcome mb-5">
        <div class="hero-banner__overlay">
            <div class="hero-banner__shell">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <span class="eyebrow hero-banner__eyebrow">Free starter kit</span>
                        <h1 class="display-5 fw-semibold mb-3 text-white">A Laravel 13 Foundation With Auth And A UI Shell Already Built</h1>
                        <p class="lead hero-banner__lead mb-4">{{ config('laraengine.app_name') }} gives you registration, login, email verification, password reset, and account deactivation wired up on Laravel 13 - styled with a custom Bootstrap shell instead of the stock scaffolding, so you're not starting from a blank page.</p>
                        <div class="d-flex flex-wrap gap-3">
                            @guest
                                <a href="{{ route('register') }}" class="btn btn-light btn-lg px-4">Create a free account</a>
                            @else
                                <a href="{{ route('dashboard') }}" class="btn btn-light btn-lg px-4">Open dashboard</a>
                            @endguest
                        </div>
                        @guest
                            <p class="small hero-banner__lead mt-3 mb-0">Free forever. No credit card required.</p>
                        @endguest
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="soft-card mb-5">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="mkt-icon mkt-icon--warm">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="10" cy="10" r="6"></circle><line x1="14.5" y1="14.5" x2="20" y2="20"></line></svg>
                </div>
                <div class="mkt-eyebrow mkt-eyebrow--warm">Auth, done</div>
                <h2 class="h4 mb-3">Registration through account deactivation.</h2>
                <p class="text-secondary mb-0">Laravel UI's Bootstrap auth scaffolding, restyled to match this template's own look - login, register, email verification, password reset, and an <code>is_active</code> flag that logs a deactivated user out mid-session.</p>
            </div>
            <div class="col-lg-4">
                <div class="mkt-icon mkt-icon--warm">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 3 22 20 2 20"></polygon><line x1="12" y1="10" x2="12" y2="14"></line><circle cx="12" cy="17" r="0.6" fill="currentColor" stroke="none"></circle></svg>
                </div>
                <div class="mkt-eyebrow mkt-eyebrow--warm">Spam-resistant signups</div>
                <h2 class="h4 mb-3">A honeypot, not a CAPTCHA.</h2>
                <p class="text-secondary mb-0">The registration form includes a hidden field bots fill in and humans never see, plus a partial-signup capture pattern that records a lead the moment someone types their email, before they finish the form.</p>
            </div>
            <div class="col-lg-4">
                <div class="mkt-icon mkt-icon--accent">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"></circle><polyline points="8 12.5 11 15.5 16 9"></polyline></svg>
                </div>
                <div class="mkt-eyebrow mkt-eyebrow--accent">Config-driven branding</div>
                <h2 class="h4 mb-3">Rebrand through two env vars.</h2>
                <p class="text-secondary mb-0">App name and domain are read from <code>config/laraengine.php</code>, not hardcoded - set <code>LARAENGINE_APP_NAME</code> and <code>LARAENGINE_DOMAIN</code> and every page title, meta tag, and footer mention updates.</p>
            </div>
        </div>
    </section>

    <section class="soft-card mb-5">
        <div class="mkt-eyebrow mkt-eyebrow--accent">Common questions</div>
        <h2 class="h3 mb-4">Before you start building</h2>
        <div class="accordion" id="landingFaq">
            <div class="accordion-item">
                <h3 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">Is this really free?</button>
                </h3>
                <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#landingFaq">
                    <div class="accordion-body text-secondary">Yes, MIT licensed. Use it, modify it, ship it commercially - no attribution required, though it's appreciated.</div>
                </div>
            </div>
            <div class="accordion-item">
                <h3 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">What's not included in this version?</button>
                </h3>
                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#landingFaq">
                    <div class="accordion-body text-secondary">Role-based access control, Stripe billing, and the scoring/membership-tier workflow are part of the full LaraEngine kit, not this free foundation. This version is deliberately just auth, the UI shell, and a couple of small production-grade patterns worth copying.</div>
                </div>
            </div>
            <div class="accordion-item">
                <h3 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">Does this include a test suite?</button>
                </h3>
                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#landingFaq">
                    <div class="accordion-body text-secondary">Yes - Pest feature tests covering registration, the honeypot, email verification, account deactivation, and security headers, plus a PHPStan level 8 config. Both ship configured, not just mentioned in the README.</div>
                </div>
            </div>
            <div class="accordion-item">
                <h3 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">How do I make this my own product?</button>
                </h3>
                <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#landingFaq">
                    <div class="accordion-body text-secondary">Set <code>LARAENGINE_APP_NAME</code> and <code>LARAENGINE_DOMAIN</code>, rewrite this page's copy, and build your authenticated area starting from <code>resources/views/dashboard.blade.php</code>.</div>
                </div>
            </div>
        </div>
    </section>

    <section class="row g-4 mb-5">
        <div class="col-lg-6">
            <div class="feature-card mkt-card--tint-accent hero-support-card h-100">
                <div class="mkt-icon mkt-icon--accent">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="9" r="3.2"></circle><circle cx="16" cy="10" r="2.6"></circle><path d="M4 19c0-2.9 2.2-5 5-5s5 2.1 5 5"></path><path d="M14.5 14.3c2.3.2 4 2.1 4 4.7"></path></svg>
                </div>
                <div class="mkt-eyebrow mkt-eyebrow--accent">Under the hood</div>
                <h2 class="h5">Queue-worker heartbeat, included</h2>
                <p class="text-secondary mb-0">A cache-backed heartbeat updates every time the queue loops or processes a job, so you have a real signal for "is my worker actually running" from day one - not something you bolt on later.</p>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="feature-card mkt-card--tint-warm hero-support-card h-100">
                <div class="mkt-icon mkt-icon--warm">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="8.5"></circle><circle cx="12" cy="12" r="5"></circle><circle cx="12" cy="12" r="1.4" fill="currentColor" stroke="none"></circle></svg>
                </div>
                <div class="mkt-eyebrow mkt-eyebrow--warm">Under the hood</div>
                <h2 class="h5">Security headers by default</h2>
                <p class="text-secondary mb-0">A middleware adds X-Content-Type-Options, X-Frame-Options, Referrer-Policy, Permissions-Policy, and Cross-Origin headers to every response - checked by its own test, not just set and forgotten.</p>
            </div>
        </div>
    </section>

    <section class="soft-card mkt-card--dark">
        <div class="row g-4 align-items-center">
            <div class="col-lg-8">
                <div class="mkt-icon mkt-icon--on-dark">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="12" x2="18" y2="12"></line><polyline points="13 6 19 12 13 18"></polyline></svg>
                </div>
                <div class="mkt-eyebrow mkt-eyebrow--accent">Start building</div>
                <h2 class="h3 mb-3">Clone it, run it, build on it.</h2>
                <p class="mb-0">Create an account to see the full auth flow, or read the README for the install steps and a note on what the paid LaraEngine kit adds on top of this foundation.</p>
                <p class="small mt-3 mb-0">Free forever. No credit card required.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                @guest
                    <a href="{{ route('register') }}" class="btn btn-light px-4">Create free account</a>
                @endguest
            </div>
        </div>
    </section>

@endsection
