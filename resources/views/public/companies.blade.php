@extends('layouts.public')

@section('title', 'Search Manufacturing Companies')
@section('meta_description', 'Browse manufacturing companies - OEM, Tier 1, Tier 2 and ancillary units across automobile, CNC, forging, foundry, sheet metal and more.')

@section('content')
<section class="page-hero">
    <div class="container">
        <nav aria-label="breadcrumb"><ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Search Companies</li>
        </ol></nav>
        <h1>Search manufacturing companies</h1>
        <p class="mb-4" style="max-width:620px">OEMs, Tier 1, Tier 2 and ancillary units — explore company profiles and their open requirements.</p>
        <form method="GET" class="search-panel" role="search">
            <div class="row g-0 align-items-center">
                <div class="col-md-4 seg"><i class="bi bi-buildings"></i><input type="text" name="q" value="{{ $filters['q'] ?? '' }}" class="form-control" placeholder="Company name" aria-label="Company name"></div>
                <div class="col-md-3 seg"><i class="bi bi-diagram-3"></i>
                    <select name="industry" class="form-select" aria-label="Industry category">
                        <option value="">All industries</option>
                        @foreach($industries as $ind)
                            <option value="{{ $ind->id }}" @selected(($filters['industry'] ?? '') == $ind->id)>{{ $ind->name }}</option>
                            @foreach($ind->children as $sub)<option value="{{ $sub->id }}" @selected(($filters['industry'] ?? '') == $sub->id)>&nbsp;&nbsp;— {{ $sub->name }}</option>@endforeach
                        @endforeach
                    </select></div>
                <div class="col-md-2 seg"><i class="bi bi-award"></i>
                    <select name="type" class="form-select" aria-label="Company type">
                        <option value="">All types</option>
                        @foreach(\App\Models\Company::TYPES as $t)<option @selected(($filters['type'] ?? '') === $t)>{{ $t }}</option>@endforeach
                    </select></div>
                <div class="col-md-2 seg"><i class="bi bi-geo-alt"></i><input type="text" name="location" value="{{ $filters['location'] ?? '' }}" class="form-control" placeholder="City / State" aria-label="Location"></div>
                <div class="col-md-1 d-grid p-1"><button class="btn btn-primary" aria-label="Search"><i class="bi bi-search"></i></button></div>
            </div>
        </form>
    </div>
</section>

<section class="py-5 bg-light-ef">
    <div class="container">
        <div class="results-bar">
            <div class="fw-bold" style="color:#111827">{{ number_format($companies->total()) }} {{ Str::plural('company', $companies->total()) }} found</div>
            <div class="d-flex flex-wrap gap-2">
                @foreach(\App\Models\Company::TYPES as $t)
                    <a href="{{ route('companies.index', array_merge(request()->except(['type', 'page']), ($filters['type'] ?? '') === $t ? [] : ['type' => $t])) }}"
                       class="chip {{ ($filters['type'] ?? '') === $t ? 'border-primary text-primary' : '' }}">{{ $t }}</a>
                @endforeach
            </div>
        </div>
        <div class="row g-4">
            @forelse($companies as $c)
                <div class="col-sm-6 col-lg-4 col-xl-3">@include('partials.company-card')</div>
            @empty
                <div class="col-12">
                    <div class="empty-state">
                        <span class="icon-tile"><i class="bi bi-buildings"></i></span>
                        <h2 class="h5">No companies match your search</h2>
                        <a href="{{ route('companies.index') }}" class="btn btn-primary mt-2">Show all companies</a>
                    </div>
                </div>
            @endforelse
        </div>
        <div class="mt-4 d-flex justify-content-center">{{ $companies->links() }}</div>
    </div>
</section>
@endsection
