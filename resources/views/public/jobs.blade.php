@extends('layouts.public')

@section('title', $title)
@section('meta_description', $metaDescription)

@php
    $labels = ['company' => 'Company', 'industry' => 'Industry', 'designation' => 'Designation', 'qualification_id' => 'Qualification',
               'experience' => 'Experience', 'skills' => 'Skills', 'location' => 'Location', 'salary_min' => 'Min ₹L', 'salary_max' => 'Max ₹L'];
    $industryNames = $industries->flatMap(fn ($i) => collect([$i])->merge($i->children))->pluck('name', 'id');
    $qualNames = $qualifications->pluck('name', 'id');
    $active = collect($filters)->filter(fn ($v, $k) => filled($v) && !($preset && $k === 'experience'));
    $display = fn ($k, $v) => match ($k) { 'industry' => $industryNames[$v] ?? $v, 'qualification_id' => $qualNames[$v] ?? $v, 'experience' => ucfirst($v), default => $v };
    $f = fn ($k) => $filters[$k] ?? '';
@endphp

@section('content')
<section class="page-hero">
    <div class="container">
        <nav aria-label="breadcrumb"><ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $title }}</li>
        </ol></nav>
        <h1>{{ $title }}</h1>
        <p class="mb-4" style="max-width:620px">{{ $metaDescription }}</p>
        <form method="GET" class="search-panel" role="search" style="max-width:880px">
            @foreach(collect($filters)->except(['designation', 'location']) as $k => $v)
                @if(filled($v) && !($preset && $k === 'experience'))<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endif
            @endforeach
            <div class="row g-0 align-items-center">
                <div class="col-md-6 seg"><i class="bi bi-search"></i><input type="text" name="designation" list="designationList" value="{{ $f('designation') }}" class="form-control" placeholder="Job title or designation" aria-label="Job designation"></div>
                <div class="col-md-4 seg"><i class="bi bi-geo-alt"></i><input type="text" name="location" value="{{ $f('location') }}" class="form-control" placeholder="City or plant location" aria-label="Location"></div>
                <div class="col-md-2 d-grid p-1"><button class="btn btn-primary">Search</button></div>
            </div>
        </form>
        <datalist id="designationList">@foreach($designations as $d)<option value="{{ $d }}">@endforeach</datalist>
    </div>
</section>

<section class="py-5 bg-light-ef">
    <div class="container">
        <div class="row g-4">
            {{-- Filters: sidebar on desktop, off-canvas on mobile --}}
            <aside class="col-lg-3">
                <div class="offcanvas-lg offcanvas-start" tabindex="-1" id="filters" aria-labelledby="filtersLabel">
                    <div class="offcanvas-header border-bottom">
                        <h2 class="offcanvas-title h5 mb-0" id="filtersLabel">Filter jobs</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#filters" aria-label="Close"></button>
                    </div>
                    <div class="offcanvas-body p-3 p-lg-0">
                        <form method="GET" class="filter-box sticky-side w-100" aria-label="Job search filters">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-bold" style="color:#111827"><i class="bi bi-sliders me-1 text-primary"></i> Filters</span>
                                @if($active->isNotEmpty())<a href="{{ url()->current() }}" class="small fw-semibold">Clear all</a>@endif
                            </div>
                            @unless($preset)
                            <div class="group">
                                <div class="group-title">Experience</div>
                                <div class="seg-toggle">
                                    @foreach(['' => 'All', 'fresher' => 'Fresher', 'experienced' => 'Experienced'] as $v => $l)
                                        <input type="radio" name="experience" id="exp-{{ $v ?: 'all' }}" value="{{ $v }}" @checked($f('experience') === $v)>
                                        <label for="exp-{{ $v ?: 'all' }}">{{ $l }}</label>
                                    @endforeach
                                </div>
                            </div>
                            @endunless
                            <div class="group">
                                <label class="group-title d-block" for="f-designation">Job designation</label>
                                <input id="f-designation" type="text" name="designation" list="designationList" value="{{ $f('designation') }}" class="form-control" placeholder="e.g. Quality Engineer">
                            </div>
                            <div class="group">
                                <label class="group-title d-block" for="f-industry">Industry category</label>
                                <select id="f-industry" name="industry" class="form-select">
                                    <option value="">All industries</option>
                                    @foreach($industries as $ind)
                                        <option value="{{ $ind->id }}" @selected($f('industry') == $ind->id)>{{ $ind->name }}</option>
                                        @foreach($ind->children as $sub)<option value="{{ $sub->id }}" @selected($f('industry') == $sub->id)>&nbsp;&nbsp;— {{ $sub->name }}</option>@endforeach
                                    @endforeach
                                </select>
                            </div>
                            <div class="group">
                                <label class="group-title d-block" for="f-company">Company name</label>
                                <input id="f-company" type="text" name="company" value="{{ $f('company') }}" class="form-control" placeholder="Any company">
                            </div>
                            <div class="group">
                                <label class="group-title d-block" for="f-qual">Qualification</label>
                                <select id="f-qual" name="qualification_id" class="form-select">
                                    <option value="">Any qualification</option>
                                    @foreach($qualifications as $q)<option value="{{ $q->id }}" @selected($f('qualification_id') == $q->id)>{{ $q->name }}</option>@endforeach
                                </select>
                            </div>
                            <div class="group">
                                <label class="group-title d-block" for="f-skills">Technical skills</label>
                                <input id="f-skills" type="text" name="skills" value="{{ $f('skills') }}" class="form-control" placeholder="CNC, PPAP, AutoCAD…">
                            </div>
                            <div class="group">
                                <label class="group-title d-block" for="f-location">Location</label>
                                <input id="f-location" type="text" name="location" value="{{ $f('location') }}" class="form-control" placeholder="City">
                            </div>
                            <div class="group">
                                <div class="group-title">Salary range (₹ lakh / year)</div>
                                <div class="d-flex gap-2 align-items-center">
                                    <input type="number" min="0" step="0.5" name="salary_min" value="{{ $f('salary_min') }}" class="form-control" placeholder="Min" aria-label="Minimum salary in lakh">
                                    <span class="text-muted">–</span>
                                    <input type="number" min="0" step="0.5" name="salary_max" value="{{ $f('salary_max') }}" class="form-control" placeholder="Max" aria-label="Maximum salary in lakh">
                                </div>
                            </div>
                            <button class="btn btn-primary w-100 mt-2">Apply filters</button>
                        </form>
                    </div>
                </div>
            </aside>

            <div class="col-lg-9">
                <div class="results-bar">
                    <div>
                        <div class="fw-bold" style="color:#111827">{{ number_format($jobs->total()) }} {{ Str::plural('job', $jobs->total()) }} found</div>
                        @if($jobs->total())<div class="small text-muted">Showing {{ $jobs->firstItem() }}–{{ $jobs->lastItem() }}, newest first</div>@endif
                    </div>
                    <div class="d-flex flex-wrap gap-2 align-items-center">
                        <div class="pill-tabs">
                            <a href="{{ route('jobs.index', request()->except(['page', 'experience'])) }}" class="{{ !$preset && !$f('experience') ? 'active' : '' }}">All</a>
                            <a href="{{ route('jobs.fresher', request()->except(['page', 'experience'])) }}" class="{{ $preset === 'fresher' || $f('experience') === 'fresher' ? 'active' : '' }}">Fresher</a>
                            <a href="{{ route('jobs.experienced', request()->except(['page', 'experience'])) }}" class="{{ $preset === 'experienced' || $f('experience') === 'experienced' ? 'active' : '' }}">Experienced</a>
                        </div>
                        <button class="btn btn-outline-primary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#filters" aria-controls="filters">
                            <i class="bi bi-sliders"></i> Filters @if($active->count())<span class="badge text-bg-primary rounded-pill ms-1">{{ $active->count() }}</span>@endif
                        </button>
                    </div>
                </div>

                @if($active->isNotEmpty())
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        @foreach($active as $k => $v)
                            <span class="active-filter">{{ $labels[$k] ?? $k }}: {{ $display($k, $v) }}
                                <a href="{{ url()->current() . '?' . http_build_query(request()->except([$k, 'page'])) }}" aria-label="Remove {{ $labels[$k] ?? $k }} filter"><i class="bi bi-x-lg"></i></a></span>
                        @endforeach
                    </div>
                @endif

                <div class="d-grid gap-3" style="grid-template-columns:minmax(0,1fr)">
                    @forelse($jobs as $job)
                        @include('partials.job-card', ['row' => true])
                    @empty
                        <div class="empty-state">
                            <span class="icon-tile"><i class="bi bi-search"></i></span>
                            <h2 class="h5">No jobs match these filters</h2>
                            <p class="text-muted mb-3">Try removing a filter or searching a nearby city.</p>
                            <a href="{{ url()->current() }}" class="btn btn-primary">Clear all filters</a>
                        </div>
                    @endforelse
                </div>
                <div class="mt-4 d-flex justify-content-center">{{ $jobs->links() }}</div>
            </div>
        </div>
    </div>
</section>
@endsection
