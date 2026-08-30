<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @php
        $isPublicMarketingPage = request()->routeIs('landing');
        $appName = config('laraengine.app_name');
    @endphp
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="@yield('robots', $isPublicMarketingPage ? 'index, follow' : 'noindex, nofollow')">
    <meta name="description" content="@yield('meta_description', $appName.' is a free Laravel 13 starter kit: Bootstrap auth scaffolding, account deactivation, honeypot-protected signups, and a queue-worker heartbeat, ready to build on.')">
    <link rel="canonical" href="@yield('canonical', url()->current())">
    <meta property="og:site_name" content="{{ $appName }}">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('og_title', trim($__env->yieldContent('title', $appName)))">
    <meta property="og:description" content="@yield('og_description', trim($__env->yieldContent('meta_description', $appName.' is a free Laravel 13 starter kit.')))">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('og_title', trim($__env->yieldContent('title', $appName)))">
    <meta name="twitter:description" content="@yield('og_description', trim($__env->yieldContent('meta_description', $appName.' is a free Laravel 13 starter kit.')))">
    <title>@yield('title', $appName)</title>
    <style>
        .skip-link {
            position: absolute;
            left: 1rem;
            top: 0.75rem;
            z-index: 2000;
            padding: 0.65rem 1rem;
            border-radius: 999px;
            background: #fff;
            color: #4f5fe2;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 12px 30px rgba(20, 33, 61, 0.18);
            transform: translateY(-5rem);
            transition: transform 0.15s ease;
        }

        .skip-link:focus {
            transform: translateY(0);
            outline: 3px solid rgba(104, 117, 245, 0.45);
            outline-offset: 3px;
        }
    </style>
    @yield('structured_data')
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body class="app-shell">
    <a href="#main-content" class="skip-link">Skip to main content</a>
    @php
        $isMarketingPage = request()->routeIs('landing');
        $isAuthPage = request()->routeIs('login', 'register', 'password.*', 'verification.*');
        $footerSeoPhrase = trim($__env->yieldContent('footer_seo_phrase'));
        $showFooter = true;
        $mainClass = $isMarketingPage ? 'pb-4' : 'py-4';
        $mainContainerClass = $isMarketingPage
            ? 'marketing-shell'
            : ($isAuthPage ? 'container-fluid px-4 px-lg-5' : 'container-fluid px-4 px-lg-5');
    @endphp
    <nav class="navbar navbar-expand-lg border-bottom bg-white sticky-top">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-semibold d-flex align-items-center" href="{{ route('landing') }}">
                {{ $appName }}
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    @auth
                        <li class="nav-item"><a class="nav-link @if(request()->routeIs('dashboard')) active @endif" href="{{ route('dashboard') }}">Dashboard</a></li>
                    @endauth
                </ul>
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    @auth
                        <li class="nav-item dropdown">
                            <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">{{ auth()->user()->name }}</a>
                            <div class="dropdown-menu dropdown-menu-end">
                                <a class="dropdown-item" href="{{ route('dashboard') }}">Dashboard</a>
                                <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                            </div>
                        </li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                        <li class="nav-item"><a class="btn btn-dark btn-sm px-3" href="{{ route('register') }}">Create account</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>
    <main id="main-content" class="{{ $mainClass }}" tabindex="-1">
        <div class="{{ $mainContainerClass }}">
            @if(session('status'))
                <div class="alert alert-success border-0 shadow-sm">{{ session('status') }}</div>
            @endif
            @yield('content')
        </div>
    </main>
    @if($showFooter)
        <footer class="marketing-footer">
            <div class="marketing-footer__inner">
                <div>
                    <div class="fw-semibold">{{ $appName }}</div>
                    <div class="small text-secondary marketing-footer__tagline">
                        <span>{{ config('laraengine.domain') }}</span>
                        <span>A free Laravel 13 starter kit.</span>
                        @if($footerSeoPhrase !== '')
                            <span>{{ $footerSeoPhrase }}</span>
                        @endif
                    </div>
                </div>
                <div class="marketing-footer__links">
                    @auth
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}">Login</a>
                        <a href="{{ route('register') }}">Create account</a>
                    @endauth
                </div>
            </div>
        </footer>
    @endif
</body>
</html>
