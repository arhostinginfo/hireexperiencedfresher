@extends('layouts.public')

@section('title', $company->company_name . ' - ' . ($company->industry?->name ?? 'Manufacturing') . ' Company in ' . $company->city)
@section('meta_description', Str::limit($company->company_name . ': ' . $company->profile, 155))

@section('content')
<section class="page-hero" style="padding-bottom:5.5rem">
    <div class="container">
        <nav aria-label="breadcrumb"><ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('companies.index') }}">Companies</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $company->company_name }}</li>
        </ol></nav>
    </div>
</section>

<section class="pb-5 bg-light-ef">
    <div class="container">
        <div class="detail-card pull-up mb-4" style="margin-top:-4.5rem">
            <div class="d-flex flex-column flex-md-row gap-4 align-items-md-center">
                @include('partials.logo', ['company' => $company, 'size' => 'xl'])
                <div class="flex-grow-1">
                    <div class="d-flex flex-wrap gap-2 mb-2">
                        <span class="badge-soft">{{ $company->company_type }}</span>
                        @if($company->industry)<span class="badge-soft-gray">{{ $company->industry->name }}</span>@endif
                        @if($company->is_featured)<span class="badge-soft-orange"><i class="bi bi-patch-check-fill"></i>Featured</span>@endif
                    </div>
                    <h1 class="h2 mb-1">{{ $company->company_name }}</h1>
                    <div class="text-muted"><i class="bi bi-geo-alt me-1"></i>{{ $company->city }}, {{ $company->state }}</div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    @if($company->websiteUrl())
                        <a href="{{ route('companies.website', $company) }}" target="_blank" rel="noopener nofollow" class="btn btn-primary"><i class="bi bi-globe2 me-1"></i> Official website</a>
                    @endif
                    @auth
                        @if(auth()->user()->isCandidate())
                            <form method="POST" action="{{ route('candidate.saved.company', $company) }}">@csrf
                                <button class="btn btn-outline-primary"><i class="bi {{ $saved ? 'bi-bookmark-fill' : 'bi-bookmark' }} me-1"></i>{{ $saved ? 'Saved' : 'Save company' }}</button>
                            </form>
                        @endif
                    @endauth
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="detail-card mb-4">
                    <h2>Company profile</h2>
                    <div class="prose">{!! nl2br(e($company->profile)) !!}</div>
                    @if($company->description)
                        <h2 class="mt-4">About {{ $company->company_name }}</h2>
                        <div class="prose mb-0">{!! nl2br(e($company->description)) !!}</div>
                    @endif
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h4 mb-0">Open requirements</h2>
                    <span class="badge-soft-green">{{ $jobs->count() }} {{ Str::plural('opening', $jobs->count()) }}</span>
                </div>
                <div class="d-grid gap-3" style="grid-template-columns:minmax(0,1fr)">
                    @forelse($jobs as $job)
                        @php $job->setRelation('company', $company); @endphp
                        @include('partials.job-card', ['row' => true])
                    @empty
                        <div class="empty-state"><span class="icon-tile"><i class="bi bi-briefcase"></i></span><p class="mb-0 text-muted">No open requirements at the moment. Check back soon.</p></div>
                    @endforelse
                </div>
            </div>
            <div class="col-lg-4">
                <div class="detail-card sticky-side">
                    <h2>Company details</h2>
                    <div class="d-grid gap-3" style="grid-template-columns:minmax(0,1fr)">
                        <div class="fact"><span class="icon-tile"><i class="bi bi-diagram-3"></i></span><div><div class="lbl">Industry</div><div class="val">{{ $company->industry?->name ?? '—' }}</div></div></div>
                        <div class="fact"><span class="icon-tile orange"><i class="bi bi-award"></i></span><div><div class="lbl">Company type</div><div class="val">{{ $company->company_type }}</div></div></div>
                        <div class="fact"><span class="icon-tile green"><i class="bi bi-geo-alt"></i></span><div><div class="lbl">Location</div><div class="val">{{ $company->address }}, {{ $company->city }}, {{ $company->state }}</div></div></div>
                        @if($company->websiteUrl())
                            <div class="fact"><span class="icon-tile sky"><i class="bi bi-globe2"></i></span><div class="min-w-0"><div class="lbl">Website</div>
                                <a href="{{ route('companies.website', $company) }}" target="_blank" rel="noopener nofollow" class="val text-primary text-break">{{ $company->website }}</a></div></div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
