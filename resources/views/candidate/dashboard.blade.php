@extends('layouts.portal')

@section('title', 'Dashboard')

@section('content')
<div class="welcome-card">
    <div>
        <h2>Welcome back, {{ Str::before($profile->full_name, ' ') ?: $profile->full_name }} 👋</h2>
        <p>Here is what's happening with your manufacturing job search.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('jobs.index') }}" class="btn btn-accent btn-sm"><i class="bi bi-search me-1"></i>Find jobs</a>
        <a href="{{ route('candidate.biodata.preview') }}" class="btn btn-light btn-sm"><i class="bi bi-file-earmark-pdf me-1"></i>My biodata</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3"><div class="stat-card c1"><div class="num">{{ $counts['applied'] }}</div><div>Jobs applied</div><i class="bi bi-send"></i></div></div>
    <div class="col-6 col-xl-3"><div class="stat-card c2"><div class="num">{{ $counts['shortlisted'] }}</div><div>Shortlisted</div><i class="bi bi-star"></i></div></div>
    <div class="col-6 col-xl-3"><div class="stat-card c3"><div class="num">{{ $counts['savedJobs'] }}</div><div>Saved jobs</div><i class="bi bi-bookmark"></i></div></div>
    <div class="col-6 col-xl-3"><div class="stat-card c4"><div class="num">{{ $counts['savedCompanies'] }}</div><div>Saved companies</div><i class="bi bi-buildings"></i></div></div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-body">
                <h3 class="h6">Biodata completion</h3>
                <div class="progress my-3" style="height:10px" role="progressbar" aria-valuenow="{{ $completion }}" aria-valuemin="0" aria-valuemax="100">
                    <div class="progress-bar" style="width: {{ $completion }}%"></div>
                </div>
                <p class="small text-muted">{{ $completion }}% complete. A complete biodata gets noticed by more companies.</p>
                <div class="d-grid gap-2">
                    <a href="{{ route('candidate.profile.edit') }}" class="btn btn-primary btn-sm">Update Biodata</a>
                    <a href="{{ route('candidate.biodata.preview') }}" class="btn btn-outline-primary btn-sm">Preview / Download PDF</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between"><h3 class="h6">Recent applications</h3><a href="{{ route('candidate.applications') }}" class="small">View all</a></div>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead><tr><th>Job</th><th>Company</th><th>Applied</th><th>Status</th></tr></thead>
                        <tbody>
                        @forelse($recentApplications as $a)
                            <tr>
                                <td><a href="{{ route('jobs.show', $a->job) }}">{{ $a->job->job_title }}</a></td>
                                <td>{{ $a->job->company->company_name }}</td>
                                <td class="small text-muted">{{ $a->created_at->format('d M Y') }}</td>
                                <td><span class="badge text-bg-{{ $a->statusColor() }}">{{ $a->statusLabel() }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-muted">You haven't applied for any jobs yet. <a href="{{ route('jobs.index') }}">Find jobs</a></td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@if($recommended->isNotEmpty())
    <h3 class="h5 mt-5 mb-3">Jobs you may be interested in</h3>
    <div class="row g-3">
        @foreach($recommended as $job)<div class="col-md-6 col-xl-3">@include('partials.job-card')</div>@endforeach
    </div>
@endif
@endsection
