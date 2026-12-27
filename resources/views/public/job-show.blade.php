@extends('layouts.public')

@section('title', $job->job_title . ' at ' . $job->company->company_name . ', ' . $job->job_location)
@section('meta_description', Str::limit($job->job_title . ' job at ' . $job->company->company_name . ' in ' . $job->job_location . '. ' . strip_tags($job->job_description), 155))

@push('meta')
<script type="application/ld+json">
{!! json_encode(array_filter([
    '@@context' => 'https://schema.org',
    '@type' => 'JobPosting',
    'title' => $job->job_title,
    'description' => nl2br(e($job->job_description)),
    'datePosted' => $job->created_at->toDateString(),
    'employmentType' => $job->employment_type === 'contract' ? 'CONTRACTOR' : 'FULL_TIME',
    'hiringOrganization' => ['@type' => 'Organization', 'name' => $job->company->company_name, 'sameAs' => $job->company->websiteUrl()],
    'jobLocation' => ['@type' => 'Place', 'address' => ['@type' => 'PostalAddress', 'addressLocality' => $job->job_location, 'addressCountry' => 'IN']],
    'baseSalary' => $job->salary_min ? ['@type' => 'MonetaryAmount', 'currency' => 'INR', 'value' => ['@type' => 'QuantitativeValue', 'minValue' => $job->salary_min, 'maxValue' => $job->salary_max, 'unitText' => 'YEAR']] : null,
]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

@php
    $type = \App\Models\JobRequirement::EMPLOYMENT_TYPES[$job->employment_type];
    $facts = [
        ['bi-person-badge', '', 'Designation', $job->job_title],
        ['bi-diagram-3', 'sky', 'Department', $job->department],
        ['bi-mortarboard', 'green', 'Qualification', $job->qualification?->name ?? 'Any'],
        ['bi-briefcase', 'orange', 'Experience', $job->experienceLabel()],
        ['bi-geo-alt', '', 'Job location', $job->job_location],
        ['bi-cash-stack', 'green', 'Salary', $job->salaryLabel()],
        ['bi-people', 'sky', 'Vacancies', $job->vacancies . ' ' . Str::plural('position', $job->vacancies)],
        ['bi-clock-history', 'orange', 'Employment type', $type],
    ];
@endphp

@section('content')
<section class="page-hero">
    <div class="container">
        <nav aria-label="breadcrumb"><ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ $job->isFresherJob() ? route('jobs.fresher') : route('jobs.experienced') }}">{{ $job->isFresherJob() ? 'Fresher Jobs' : 'Experienced Jobs' }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $job->job_title }}</li>
        </ol></nav>
        <div class="d-flex flex-column flex-md-row gap-4 align-items-md-center">
            @include('partials.logo', ['company' => $job->company, 'size' => 'lg'])
            <div class="flex-grow-1">
                <div class="d-flex flex-wrap gap-2 mb-2">
                    <span class="{{ $job->isFresherJob() ? 'badge-soft-green' : 'badge-soft' }}">{{ $job->isFresherJob() ? 'Fresher job' : 'Experienced job' }}</span>
                    <span class="badge-soft-orange">{{ $type }}</span>
                </div>
                <h1 class="mb-2">{{ $job->job_title }}</h1>
                <div class="d-flex flex-wrap gap-3" style="color:#cbd5e1">
                    <a href="{{ route('companies.show', $job->company) }}" class="fw-semibold" style="color:#fff"><i class="bi bi-buildings me-1"></i>{{ $job->company->company_name }}</a>
                    <span><i class="bi bi-geo-alt me-1"></i>{{ $job->job_location }}</span>
                    <span><i class="bi bi-calendar3 me-1"></i>Posted {{ $job->created_at->diffForHumans() }}</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="pb-5 bg-light-ef">
    <div class="container">
        <div class="row g-4 pull-up">
            <div class="col-lg-8">
                <div class="detail-card mb-4">
                    <h2>Job overview</h2>
                    <div class="fact-grid">
                        @foreach($facts as [$icon, $tone, $lbl, $val])
                            <div class="fact"><span class="icon-tile {{ $tone }}"><i class="bi {{ $icon }}"></i></span><div class="min-w-0"><div class="lbl">{{ $lbl }}</div><div class="val">{{ $val }}</div></div></div>
                        @endforeach
                    </div>
                </div>
                <div class="detail-card mb-4">
                    <h2>Job description &amp; responsibilities</h2>
                    <div class="prose">{!! nl2br(e($job->job_description)) !!}</div>
                </div>
                <div class="detail-card">
                    <h2>Required technical skills</h2>
                    <div>@foreach(preg_split('/\s*,\s*/', $job->skills) as $s) @if($s)<span class="skill-chip">{{ $s }}</span>@endif @endforeach</div>
                    @if($job->industry_experience)
                        <h2 class="mt-4">Preferred manufacturing experience</h2>
                        <p class="mb-0"><i class="bi bi-gear-wide-connected text-accent me-2"></i>{{ $job->industry_experience }}</p>
                    @endif
                </div>
            </div>

            <div class="col-lg-4">
                <div class="sticky-side d-grid gap-4">
                    <div class="detail-card text-center">
                        <div class="text-muted small fw-semibold">Salary</div>
                        <div class="h4 mb-3">{{ $job->salaryLabel() }}</div>
                        @auth
                            @if(auth()->user()->isCandidate())
                                @if($applied)
                                    <button class="btn btn-success w-100 btn-lg" disabled><i class="bi bi-check2-circle me-1"></i> Applied</button>
                                    <a href="{{ route('candidate.applications') }}" class="small d-block mt-2">Track application status</a>
                                @else
                                    <form method="POST" action="{{ route('candidate.jobs.apply', $job) }}">@csrf<button class="btn btn-primary w-100 btn-lg">Apply now <i class="bi bi-send ms-1"></i></button></form>
                                @endif
                                <form method="POST" action="{{ route('candidate.saved.job', $job) }}" class="mt-2">@csrf
                                    <button class="btn btn-outline-primary w-100"><i class="bi {{ $saved ? 'bi-bookmark-fill' : 'bi-bookmark' }} me-1"></i>{{ $saved ? 'Saved to shortlist' : 'Save job' }}</button>
                                </form>
                            @else
                                <p class="small text-muted mb-0">Log in with a candidate account to apply.</p>
                            @endif
                        @else
                            <a href="{{ route('candidate.login') }}" class="btn btn-primary w-100 btn-lg">Login to apply</a>
                            <p class="small text-muted mt-2 mb-0">New here? <a href="{{ route('candidate.register') }}" class="fw-semibold">Register as Candidate</a></p>
                        @endauth
                    </div>

                    <div class="detail-card">
                        <div class="d-flex gap-3 align-items-center mb-3">
                            @include('partials.logo', ['company' => $job->company])
                            <div class="min-w-0">
                                <div class="fw-bold" style="color:#111827">{{ $job->company->company_name }}</div>
                                <div class="small text-muted">{{ $job->company->company_type }} · {{ $job->company->industry?->name }}</div>
                            </div>
                        </div>
                        <p class="small text-muted">{{ Str::limit($job->company->profile, 180) }}</p>
                        <div class="d-flex gap-2">
                            <a href="{{ route('companies.show', $job->company) }}" class="btn btn-outline-primary btn-sm flex-fill">Company profile</a>
                            @if($job->company->websiteUrl())
                                <a href="{{ route('companies.website', $job->company) }}" target="_blank" rel="noopener nofollow" class="btn btn-outline-primary btn-sm" aria-label="Official website"><i class="bi bi-box-arrow-up-right"></i></a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if($similar->isNotEmpty())
            <div class="section-head mt-5 mb-3"><h2 class="h3 mb-0">Similar jobs</h2></div>
            <div class="row g-4">
                @foreach($similar as $job)<div class="col-md-6 col-xl-3">@include('partials.job-card')</div>@endforeach
            </div>
        @endif
    </div>
</section>
@endsection
