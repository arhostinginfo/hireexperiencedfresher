@extends('layouts.public')

@section('title', 'Manufacturing Jobs for Freshers & Experienced Professionals')
@section('meta_description', 'Search manufacturing jobs and companies - automobile, CNC, sheet metal, fabrication, foundry, forging, plastics and more. Register free as a candidate or employer.')

@php
    $icons = ['bi-car-front', 'bi-layers', 'bi-fire', 'bi-droplet-half', 'bi-gear-wide-connected', 'bi-cup-hot', 'bi-hammer',
              'bi-cpu', 'bi-gear', 'bi-tools', 'bi-box-seam', 'bi-moisture', 'bi-building-gear'];
    $heroJob = $latestJobs->first();
@endphp

@section('content')
{{-- ===================== HERO: Search Jobs / Search Companies ===================== --}}
<section class="ef-hero">
    <div class="container">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-lg-7">
                <span class="hero-pill mb-4"><span class="dot">{{ number_format($stats['vacancies']) }}+</span> live vacancies across {{ $industries->count() }} manufacturing industries</span>
                <h1 class="mb-4">Where manufacturing talent meets the <span class="text-gradient">right plant.</span></h1>
                <p class="lead mb-4">One portal for freshers and experienced professionals in production, quality, CNC, tool room, maintenance, purchase and stores — and for the companies hiring them.</p>

                <div class="search-tabs" role="tablist">
                    <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#searchJobs" type="button" role="tab" aria-selected="true"><i class="bi bi-briefcase me-1"></i>Search Jobs</button>
                    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#searchCompanies" type="button" role="tab" aria-selected="false"><i class="bi bi-buildings me-1"></i>Search Companies</button>
                </div>
                <div class="tab-content">
                    <form id="searchJobs" class="tab-pane fade show active search-panel" action="{{ route('jobs.index') }}" method="GET" role="search">
                        <div class="row g-0 align-items-center">
                            <div class="col-md-4 seg"><i class="bi bi-search"></i>
                                <input type="text" name="designation" class="form-control" placeholder="Job title, e.g. CNC Operator" aria-label="Job title or designation"></div>
                            <div class="col-md-3 seg"><i class="bi bi-geo-alt"></i>
                                <input type="text" name="location" class="form-control" placeholder="City" aria-label="Location"></div>
                            <div class="col-md-3 seg"><i class="bi bi-person-badge"></i>
                                <select name="experience" class="form-select" aria-label="Experience">
                                    <option value="">Any</option><option value="fresher">Fresher</option><option value="experienced">Experienced</option>
                                </select></div>
                            <div class="col-md-2 d-grid p-1"><button class="btn btn-primary">Search</button></div>
                        </div>
                    </form>
                    <form id="searchCompanies" class="tab-pane fade search-panel" action="{{ route('companies.index') }}" method="GET" role="search">
                        <div class="row g-0 align-items-center">
                            <div class="col-md-5 seg"><i class="bi bi-buildings"></i>
                                <input type="text" name="q" class="form-control" placeholder="Company name" aria-label="Company name"></div>
                            <div class="col-md-5 seg"><i class="bi bi-diagram-3"></i>
                                <select name="industry" class="form-select" aria-label="Industry">
                                    <option value="">All industries</option>
                                    @foreach($industries as $ind)<option value="{{ $ind->id }}">{{ $ind->name }}</option>@endforeach
                                </select></div>
                            <div class="col-md-2 d-grid p-1"><button class="btn btn-primary">Search</button></div>
                        </div>
                    </form>
                </div>

                <div class="d-flex flex-wrap align-items-center gap-2 mt-4">
                    <span class="small me-1" style="color:#94a3b8">Trending:</span>
                    <a href="{{ route('jobs.index', ['designation' => 'CNC']) }}" class="chip chip-dark">CNC Operator</a>
                    <a href="{{ route('jobs.index', ['designation' => 'Quality']) }}" class="chip chip-dark">Quality Engineer</a>
                    <a href="{{ route('jobs.index', ['designation' => 'Trainee']) }}" class="chip chip-dark">Graduate Trainee</a>
                    <a href="{{ route('jobs.index', ['designation' => 'Maintenance']) }}" class="chip chip-dark">Maintenance</a>
                </div>

                <div class="d-flex flex-wrap gap-4 gap-md-5 mt-5">
                    <div class="hero-stat"><div class="num">{{ number_format($stats['jobs']) }}</div><div class="lbl">Active job postings</div></div>
                    <div class="hero-stat"><div class="num">{{ number_format($stats['companies']) }}</div><div class="lbl">Verified companies</div></div>
                    <div class="hero-stat"><div class="num">{{ number_format($stats['fresher']) }}</div><div class="lbl">Fresher openings</div></div>
                </div>
            </div>

            {{-- Illustrative product visual --}}
            <div class="col-lg-5 d-none d-lg-block" aria-hidden="true">
                <div class="hero-visual">
                    <div class="glass main-card">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge-soft-orange"><i class="bi bi-lightning-charge-fill"></i> Latest opening</span>
                            <i class="bi bi-bookmark text-muted"></i>
                        </div>
                        @if($heroJob)
                            <div class="d-flex gap-3 align-items-center mb-3">
                                @include('partials.logo', ['company' => $heroJob->company])
                                <div class="min-w-0">
                                    <div class="fw-bold text-truncate" style="color:#111827;font-size:1.1rem">{{ $heroJob->job_title }}</div>
                                    <div class="small text-muted text-truncate">{{ $heroJob->company->company_name }} · {{ $heroJob->job_location }}</div>
                                </div>
                            </div>
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <span class="badge-soft"><i class="bi bi-briefcase"></i>{{ $heroJob->experienceLabel() }}</span>
                                <span class="badge-soft-gray">{{ $heroJob->department }}</span>
                                <span class="badge-soft-green">{{ $heroJob->vacancies }} {{ Str::plural('opening', $heroJob->vacancies) }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                <span class="fw-bold" style="color:#111827">{{ $heroJob->salaryLabel() }}</span>
                                <span class="btn btn-primary btn-sm">Apply now</span>
                            </div>
                        @else
                            <div class="fw-bold" style="color:#111827">Your next role is one search away</div>
                        @endif
                    </div>
                    <div class="glass float-a">
                        <div class="d-flex align-items-center gap-2 mb-2"><span class="icon-tile green" style="width:34px;height:34px;font-size:.95rem"><i class="bi bi-file-earmark-person"></i></span><span class="fw-bold small" style="color:#111827">Biodata generated</span></div>
                        <div class="mini-bar mb-2"><div style="width:92%"></div></div>
                        <div class="d-flex justify-content-between small"><span class="text-muted">92% complete</span><span class="text-primary fw-semibold"><i class="bi bi-download"></i> PDF</span></div>
                    </div>
                    <div class="glass float-b">
                        <div class="small fw-bold mb-2" style="color:#111827">New applications today</div>
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="avatar-stack">
                                <span style="background:#4f46e5">RP</span><span style="background:#ff7a1a">SK</span><span style="background:#10b981">AM</span><span style="background:#0ea5e9">+9</span>
                            </div>
                            <i class="bi bi-graph-up-arrow text-success fs-5"></i>
                        </div>
                    </div>
                    <div class="glass float-c"><span class="small fw-bold" style="color:#111827"><i class="bi bi-patch-check-fill text-primary me-1"></i>Shortlisted!</span></div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Industry strip --}}
<div class="ind-strip" aria-label="Manufacturing industries">
    <div class="ind-track">
        @foreach([1, 2] as $pass)
            @foreach($industries as $ind)
                <a href="{{ route('jobs.index', ['industry' => $ind->id]) }}" @if($pass === 2) aria-hidden="true" tabindex="-1" @endif><i class="bi bi-gear-fill"></i>{{ $ind->name }}</a>
            @endforeach
        @endforeach
    </div>
</div>

{{-- ===================== Register as Candidate / Register as Employer ===================== --}}
<section class="section-sm pt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-6 reveal">
                <div class="cta-split brand">
                    <span class="eyebrow text-white">For job seekers</span>
                    <h3 class="h2 mt-2 mb-2">Register as Candidate</h3>
                    <p class="mb-0">Fill your details once — we turn them into a professional biodata you can download as PDF.</p>
                    <ul>
                        <li><i class="bi bi-check-circle-fill"></i>Fresher &amp; experienced manufacturing jobs</li>
                        <li><i class="bi bi-check-circle-fill"></i>Auto-generated biodata with PDF download</li>
                        <li><i class="bi bi-check-circle-fill"></i>Track every application's status</li>
                    </ul>
                    <a href="{{ route('candidate.register') }}" class="btn btn-white btn-lg">Create free profile <i class="bi bi-arrow-right ms-1"></i></a>
                </div>
            </div>
            <div class="col-lg-6 reveal">
                <div class="cta-split dark">
                    <span class="eyebrow" style="color:#ff9a4d">For employers</span>
                    <h3 class="h2 mt-2 mb-2">Register as Employer</h3>
                    <p class="mb-0">OEMs, Tier 1, Tier 2 and ancillary units — post requirements and reach candidates who know the shop floor.</p>
                    <ul>
                        <li><i class="bi bi-check-circle-fill"></i>Post multiple employee requirements</li>
                        <li><i class="bi bi-check-circle-fill"></i>Search candidates by skills &amp; experience</li>
                        <li><i class="bi bi-check-circle-fill"></i>Shortlist, download biodata, contact</li>
                    </ul>
                    <a href="{{ route('company.register') }}" class="btn btn-accent btn-lg">Register your company <i class="bi bi-arrow-right ms-1"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Admin-managed banners --}}
@if($banners->isNotEmpty())
<section class="pb-4">
    <div class="container">
        <div id="bannerCarousel" class="carousel slide reveal" data-bs-ride="carousel" aria-label="Announcements">
            <div class="carousel-inner">
                @foreach($banners as $b)
                    <div class="carousel-item @if($loop->first) active @endif">
                        <div class="promo-banner" style="background-image: {{ $b->image_path ? "linear-gradient(90deg, rgba(11,16,38,.92), rgba(11,16,38,.35)), url('".asset('storage/'.$b->image_path)."')" : 'linear-gradient(120deg, #0b1026, #312e81)' }}">
                            <div>
                                <h3>{{ $b->title }}</h3>
                                @if($b->subtitle)<p class="mb-0" style="color:#cbd5e1">{{ $b->subtitle }}</p>@endif
                            </div>
                            @if($b->link_url)<a href="{{ $b->link_url }}" class="btn btn-accent">Learn more <i class="bi bi-arrow-right"></i></a>@endif
                        </div>
                    </div>
                @endforeach
            </div>
            @if($banners->count() > 1)
                <button class="carousel-control-prev" type="button" data-bs-target="#bannerCarousel" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span><span class="visually-hidden">Previous</span></button>
                <button class="carousel-control-next" type="button" data-bs-target="#bannerCarousel" data-bs-slide="next"><span class="carousel-control-next-icon"></span><span class="visually-hidden">Next</span></button>
            @endif
        </div>
    </div>
</section>
@endif

{{-- ===================== Latest Manufacturing Jobs ===================== --}}
<section class="section bg-light-ef">
    <div class="container">
        <div class="section-head reveal">
            <div>
                <span class="eyebrow">Fresh on the board</span>
                <h2 class="section-title">Latest <span>manufacturing jobs</span></h2>
            </div>
            <a href="{{ route('jobs.index') }}" class="link-arrow">Browse all jobs <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="row g-4">
            @forelse($latestJobs as $job)
                <div class="col-md-6 col-xl-3 reveal">@include('partials.job-card')</div>
            @empty
                <div class="col-12"><div class="empty-state"><span class="icon-tile"><i class="bi bi-briefcase"></i></span><p class="mb-0">New jobs will appear here soon.</p></div></div>
            @endforelse
        </div>
    </div>
</section>

{{-- ===================== Explore by industry ===================== --}}
<section class="section">
    <div class="container">
        <div class="section-head reveal">
            <div>
                <span class="eyebrow">Manufacturing only</span>
                <h2 class="section-title">Explore by <span>industry</span></h2>
                <p class="section-sub">Every company on ExperiencedFreshers.com is a manufacturer. Pick your segment.</p>
            </div>
            <a href="{{ route('companies.index') }}" class="link-arrow">All companies <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="row g-3 g-lg-4">
            @foreach($industries as $i => $ind)
                <div class="col-6 col-md-4 col-lg-3 reveal">
                    <a href="{{ route('jobs.index', ['industry' => $ind->id]) }}" class="cat-card">
                        <i class="bi {{ $icons[$i % count($icons)] }}"></i>
                        <h3>{{ $ind->name }}</h3>
                        <small>{{ $ind->companies_count }} {{ Str::plural('company', $ind->companies_count) }} <i class="bi bi-arrow-right"></i></small>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===================== Fresher / Experienced Opportunities ===================== --}}
<section class="section bg-light-ef">
    <div class="container">
        <div class="row g-4 g-xl-5">
            <div class="col-lg-6 reveal">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="icon-tile green"><i class="bi bi-mortarboard"></i></span>
                    <div>
                        <h2 class="h3 mb-0">Fresher opportunities</h2>
                        <div class="small text-muted">{{ $stats['fresher'] }} openings for ITI, Diploma &amp; Engineering freshers</div>
                    </div>
                </div>
                <div class="d-grid gap-2 mb-3" style="grid-template-columns:minmax(0,1fr)">
                    @forelse($fresherJobs as $job) @include('partials.job-mini') @empty <div class="empty-state py-4">No fresher jobs yet.</div> @endforelse
                </div>
                <a href="{{ route('jobs.fresher') }}" class="btn btn-outline-primary">View all fresher jobs <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="col-lg-6 reveal">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="icon-tile orange"><i class="bi bi-award"></i></span>
                    <div>
                        <h2 class="h3 mb-0">Experienced professional opportunities</h2>
                        <div class="small text-muted">{{ $stats['experienced'] }} openings for skilled professionals</div>
                    </div>
                </div>
                <div class="d-grid gap-2 mb-3" style="grid-template-columns:minmax(0,1fr)">
                    @forelse($experiencedJobs as $job) @include('partials.job-mini') @empty <div class="empty-state py-4">No experienced jobs yet.</div> @endforelse
                </div>
                <a href="{{ route('jobs.experienced') }}" class="btn btn-outline-primary">View all experienced jobs <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>

{{-- ===================== Featured Manufacturing Companies ===================== --}}
@if($featuredCompanies->isNotEmpty())
<section class="section">
    <div class="container">
        <div class="section-head reveal">
            <div>
                <span class="eyebrow">Hiring now</span>
                <h2 class="section-title">Featured <span>manufacturing companies</span></h2>
            </div>
            <a href="{{ route('companies.index') }}" class="link-arrow">Search companies <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="row g-4">
            @foreach($featuredCompanies as $c)
                <div class="col-sm-6 col-lg-3 reveal">@include('partials.company-card')</div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ===================== How it works ===================== --}}
<section class="section {{ $featuredCompanies->isNotEmpty() ? 'bg-light-ef' : '' }}">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <span class="eyebrow">Simple by design</span>
            <h2 class="section-title">How it <span>works</span></h2>
            <div class="pill-tabs mt-4" role="tablist">
                <button class="active" data-bs-toggle="pill" data-bs-target="#howCandidate" type="button" role="tab">For candidates</button>
                <button data-bs-toggle="pill" data-bs-target="#howCompany" type="button" role="tab">For companies</button>
            </div>
        </div>
        <div class="tab-content">
            <div class="tab-pane fade show active" id="howCandidate" role="tabpanel">
                <div class="row g-4">
                    @foreach([
                        ['bi-person-plus', '', 'Register', 'Sign up with your name, mobile number and email, then verify your email.'],
                        ['bi-file-earmark-person', 'green', 'Build your biodata', 'Add education, skills and manufacturing skills — your biodata is generated automatically.'],
                        ['bi-search', 'sky', 'Search & apply', 'Filter by company, industry, designation, skills, location and salary. Apply in one click.'],
                        ['bi-graph-up-arrow', 'orange', 'Track status', 'See when you are under review, shortlisted or selected.'],
                    ] as $n => [$icon, $tone, $title, $text])
                        <div class="col-md-6 col-lg-3"><div class="step-card"><span class="step-num">0{{ $n + 1 }}</span><span class="icon-tile {{ $tone }} mb-3"><i class="bi {{ $icon }}"></i></span><h3 class="h6 fw-bold">{{ $title }}</h3><p class="small text-muted mb-0">{{ $text }}</p></div></div>
                    @endforeach
                </div>
            </div>
            <div class="tab-pane fade" id="howCompany" role="tabpanel">
                <div class="row g-4">
                    @foreach([
                        ['bi-building-add', '', 'Register company', 'Add your company type, industry, location, website, HR contact and logo.'],
                        ['bi-patch-check', 'green', 'Get approved', 'Our team verifies your profile, which then goes live on the portal.'],
                        ['bi-briefcase', 'sky', 'Post requirements', 'Create multiple requirements with department, experience, skills and salary.'],
                        ['bi-star', 'orange', 'Shortlist & contact', 'Search candidates, download biodata PDFs and contact shortlisted people.'],
                    ] as $n => [$icon, $tone, $title, $text])
                        <div class="col-md-6 col-lg-3"><div class="step-card"><span class="step-num">0{{ $n + 1 }}</span><span class="icon-tile {{ $tone }} mb-3"><i class="bi {{ $icon }}"></i></span><h3 class="h6 fw-bold">{{ $title }}</h3><p class="small text-muted mb-0">{{ $text }}</p></div></div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('meta')
<script type="application/ld+json">
{!! json_encode(['@@context' => 'https://schema.org', '@type' => 'WebSite', 'name' => 'ExperiencedFreshers.com', 'url' => url('/'),
    'potentialAction' => ['@type' => 'SearchAction', 'target' => route('jobs.index') . '?designation={search_term_string}', 'query-input' => 'required name=search_term_string']], JSON_UNESCAPED_SLASHES) !!}
</script>
@endpush
