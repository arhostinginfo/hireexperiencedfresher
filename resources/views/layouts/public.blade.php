<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0b1026">
    <title>@yield('title', 'Manufacturing Jobs for Freshers & Experienced') | ExperiencedFreshers.com</title>
    <meta name="description" content="@yield('meta_description', 'ExperiencedFreshers.com - the job portal exclusively for manufacturing companies, freshers and experienced professionals.')">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:site_name" content="ExperiencedFreshers.com">
    <meta property="og:title" content="@yield('title', 'Manufacturing Jobs for Freshers & Experienced')">
    <meta property="og:description" content="@yield('meta_description', 'Manufacturing jobs for freshers and experienced professionals.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">
    @stack('meta')
    <script>document.documentElement.classList.add('js');</script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}" rel="stylesheet">
</head>
<body>
<a href="#main" class="skip-link">Skip to content</a>

<nav class="navbar navbar-expand-xl ef-nav sticky-top py-3" aria-label="Main">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}" aria-label="ExperiencedFreshers.com home">
            <span class="brand-mark">EF</span>
            <span class="brand-name">Experienced<span>Freshers</span></span>
        </a>
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <i class="bi bi-list fs-2"></i>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav mx-auto gap-xl-1 mt-3 mt-xl-0">
                <li class="nav-item"><a class="nav-link @if(request()->routeIs('home')) active @endif" href="{{ route('home') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link @if(request()->routeIs('jobs.index', 'jobs.show')) active @endif" href="{{ route('jobs.index') }}">Find Jobs</a></li>
                <li class="nav-item"><a class="nav-link @if(request()->routeIs('companies.*')) active @endif" href="{{ route('companies.index') }}">Search Companies</a></li>
                <li class="nav-item"><a class="nav-link @if(request()->routeIs('jobs.fresher')) active @endif" href="{{ route('jobs.fresher') }}">Fresher Jobs</a></li>
                <li class="nav-item"><a class="nav-link @if(request()->routeIs('jobs.experienced')) active @endif" href="{{ route('jobs.experienced') }}">Experienced Jobs</a></li>
                <li class="nav-item"><a class="nav-link @if(request()->routeIs('about')) active @endif" href="{{ route('about') }}">About Us</a></li>
                <li class="nav-item"><a class="nav-link @if(request()->routeIs('contact')) active @endif" href="{{ route('contact') }}">Contact Us</a></li>
            </ul>
            <div class="d-flex flex-wrap gap-2 align-items-center py-3 py-xl-0">
                @auth
                    <a href="{{ route(auth()->user()->dashboardRoute()) }}" class="btn btn-primary btn-sm"><i class="bi bi-grid me-1"></i> My Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-outline-primary btn-sm">Logout</button></form>
                @else
                    <div class="dropdown">
                        <button class="btn btn-outline-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">Login</button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('candidate.login') }}"><i class="bi bi-person me-2 text-primary"></i>Candidate Login</a></li>
                            <li><a class="dropdown-item" href="{{ route('company.login') }}"><i class="bi bi-building me-2 text-primary"></i>Company Login</a></li>
                        </ul>
                    </div>
                    <div class="dropdown">
                        <button class="btn btn-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">Register</button>
                        <ul class="dropdown-menu dropdown-menu-end" style="min-width:270px">
                            <li><a class="dropdown-item d-flex gap-3 align-items-start py-2" href="{{ route('candidate.register') }}">
                                <span class="icon-tile" style="width:38px;height:38px;font-size:1rem"><i class="bi bi-person-plus"></i></span>
                                <span><span class="d-block fw-bold">Register as Candidate</span><small class="text-muted">Build your biodata &amp; apply</small></span></a></li>
                            <li><a class="dropdown-item d-flex gap-3 align-items-start py-2" href="{{ route('company.register') }}">
                                <span class="icon-tile orange" style="width:38px;height:38px;font-size:1rem"><i class="bi bi-building-add"></i></span>
                                <span><span class="d-block fw-bold">Register as Company</span><small class="text-muted">Post requirements &amp; hire</small></span></a></li>
                        </ul>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</nav>

<main id="main">
    @if(session('success') || session('error'))
        <div class="container mt-3">
            @if(session('success'))<div class="alert alert-success d-flex align-items-center gap-2"><i class="bi bi-check-circle-fill"></i>{{ session('success') }}</div>@endif
            @if(session('error'))<div class="alert alert-danger d-flex align-items-center gap-2"><i class="bi bi-exclamation-circle-fill"></i>{{ session('error') }}</div>@endif
        </div>
    @endif
    @yield('content')
</main>

<footer class="ef-footer">
    <div class="container">
        @unless(request()->routeIs('*.login', '*.register', 'password.*', 'verification.*'))
        <div class="footer-cta d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
            <div>
                <h3 class="h4">Ready for your next shift in manufacturing?</h3>
                <p>Freshers and experienced professionals — build your biodata in minutes and apply.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('candidate.register') }}" class="btn btn-white">Register as Candidate</a>
                <a href="{{ route('company.register') }}" class="btn btn-ghost-light">Register as Company</a>
            </div>
        </div>
        @endunless
        <div class="row g-4">
            <div class="col-lg-4">
                <a class="d-inline-flex align-items-center gap-2 text-white fw-bold fs-5" href="{{ route('home') }}"><span class="brand-mark">EF</span>ExperiencedFreshers.com</a>
                <p class="mt-3 small" style="max-width:340px">The job portal built exclusively for manufacturing — connecting plants, OEMs and suppliers with fresher and experienced talent.</p>
                <ul class="list-unstyled small mb-0">
                    <li class="mb-2"><i class="bi bi-envelope me-2"></i><a href="mailto:{{ $site('contact_email') }}">{{ $site('contact_email') }}</a></li>
                    <li class="mb-2"><i class="bi bi-telephone me-2"></i>{{ $site('contact_phone') }}</li>
                    <li><i class="bi bi-geo-alt me-2"></i>{{ $site('contact_address') }}</li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h6>For Candidates</h6>
                <ul class="list-unstyled small links">
                    <li><a href="{{ route('jobs.index') }}">Find Jobs</a></li>
                    <li><a href="{{ route('jobs.fresher') }}">Fresher Jobs</a></li>
                    <li><a href="{{ route('jobs.experienced') }}">Experienced Jobs</a></li>
                    <li><a href="{{ route('candidate.register') }}">Register as Candidate</a></li>
                    <li><a href="{{ route('candidate.login') }}">Candidate Login</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h6>For Companies</h6>
                <ul class="list-unstyled small links">
                    <li><a href="{{ route('companies.index') }}">Search Companies</a></li>
                    <li><a href="{{ route('company.register') }}">Register as Company</a></li>
                    <li><a href="{{ route('company.login') }}">Company Login</a></li>
                    <li><a href="{{ route('about') }}">About Us</a></li>
                    <li><a href="{{ route('contact') }}">Contact Us</a></li>
                </ul>
            </div>
            <div class="col-lg-4">
                <h6>Manufacturing Industries</h6>
                <div class="d-flex flex-wrap gap-2">
                    @foreach($footerIndustries as $ind)
                        <a href="{{ route('jobs.index', ['industry' => $ind->id]) }}" class="chip chip-dark" style="font-size:.76rem;padding:.3rem .7rem">{{ $ind->name }}</a>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="bottom d-flex flex-column flex-md-row justify-content-between gap-2 small">
            <span>&copy; {{ date('Y') }} ExperiencedFreshers.com. All rights reserved.</span>
            <span>Made for India's manufacturing workforce <i class="bi bi-gear-fill text-accent"></i></span>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Reveal-on-scroll (content is visible without JS; respects reduced motion via CSS)
    (function () {
        const els = document.querySelectorAll('.reveal');
        if (!('IntersectionObserver' in window)) { els.forEach(e => e.classList.add('in')); return; }
        const io = new IntersectionObserver(entries => entries.forEach(en => { if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); } }), { rootMargin: '0px 0px -40px 0px' });
        els.forEach(e => io.observe(e));
    })();
</script>
<script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}"></script>
@stack('scripts')
</body>
</html>
