{{-- Job card. Pass $row = true for the wide list layout. --}}
@php
    $isNew = $job->created_at->gt(now()->subDays(3));
    $type = \App\Models\JobRequirement::EMPLOYMENT_TYPES[$job->employment_type];
@endphp
@if($row ?? false)
<article class="job-card job-row">
    @include('partials.logo', ['company' => $job->company])
    <div class="flex-grow-1 min-w-0">
        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
            <a href="{{ route('jobs.show', $job) }}" class="title">{{ $job->job_title }}</a>
            @if($isNew)<span class="badge-soft-orange">New</span>@endif
        </div>
        <div class="meta mb-2">
            <span><i class="bi bi-buildings"></i>{{ $job->company->company_name }}</span>
            <span><i class="bi bi-geo-alt"></i>{{ $job->job_location }}</span>
            <span><i class="bi bi-clock"></i>{{ $job->created_at->diffForHumans() }}</span>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <span class="{{ $job->isFresherJob() ? 'badge-soft-green' : 'badge-soft' }}"><i class="bi bi-briefcase"></i>{{ $job->experienceLabel() }}</span>
            <span class="badge-soft-gray">{{ $type }}</span>
            <span class="badge-soft-gray">{{ $job->department }}</span>
            @if($job->qualification)<span class="badge-soft-gray d-none d-md-inline-flex"><i class="bi bi-mortarboard"></i>{{ $job->qualification->name }}</span>@endif
        </div>
    </div>
    <div class="text-md-end flex-shrink-0">
        <div class="salary mb-2">{{ $job->salaryLabel() }}</div>
        <span class="btn btn-outline-primary btn-sm">View job <i class="bi bi-arrow-right"></i></span>
    </div>
</article>
@else
<article class="job-card">
    <div class="d-flex gap-3 align-items-start">
        @include('partials.logo', ['company' => $job->company])
        <div class="flex-grow-1 min-w-0">
            <a href="{{ route('jobs.show', $job) }}" class="title clamp-2">{{ $job->job_title }}</a>
            <div class="text-muted small text-truncate">{{ $job->company->company_name }}</div>
        </div>
    </div>
    <div class="meta mt-3">
        <span><i class="bi bi-geo-alt"></i>{{ $job->job_location }}</span>
        <span><i class="bi bi-diagram-3"></i>{{ $job->department }}</span>
    </div>
    <div class="d-flex flex-wrap gap-2 mt-3">
        <span class="{{ $job->isFresherJob() ? 'badge-soft-green' : 'badge-soft' }}"><i class="bi bi-briefcase"></i>{{ $job->experienceLabel() }}</span>
        <span class="badge-soft-gray">{{ $type }}</span>
        @if($isNew)<span class="badge-soft-orange">New</span>@endif
    </div>
    <div class="foot mt-3">
        <span class="salary">{{ $job->salaryLabel() }}</span>
        <span class="posted">{{ $job->created_at->diffForHumans(null, true) }} ago</span>
    </div>
</article>
@endif
