@extends('layouts.portal')

@section('title', 'Company Dashboard')

@section('content')
@if($company->status === 'pending')
    <div class="alert alert-warning"><i class="bi bi-hourglass-split me-1"></i> Your company profile is <strong>awaiting admin approval</strong>. Job posting and candidate search will be enabled once approved.</div>
@elseif($company->status === 'rejected')
    <div class="alert alert-danger"><i class="bi bi-x-circle me-1"></i> Your company profile was not approved. Reason: {{ $company->rejection_reason ?: 'Not specified' }}. Please update your <a href="{{ route('company.profile.edit') }}">profile</a> and contact the administrator.</div>
@endif

<div class="welcome-card">
    <div class="d-flex align-items-center gap-3 min-w-0">
        @include('partials.logo', ['company' => $company])
        <div class="min-w-0">
            <h2>{{ $company->company_name }}</h2>
            <p class="small">{{ $company->company_type }} · {{ $company->city }}, {{ $company->state }}</p>
        </div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        @if($company->isApproved())
            <a href="{{ route('companies.show', $company) }}" target="_blank" class="btn btn-light btn-sm"><i class="bi bi-box-arrow-up-right me-1"></i>Public profile</a>
            <a href="{{ route('company.jobs.create') }}" class="btn btn-accent btn-sm"><i class="bi bi-plus-lg me-1"></i>Post requirement</a>
        @else
            <a href="{{ route('company.profile.edit') }}" class="btn btn-light btn-sm">Update profile</a>
        @endif
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3"><div class="stat-card c1"><div class="num">{{ $counts['activeJobs'] }}</div><div>Active requirements</div><i class="bi bi-briefcase"></i></div></div>
    <div class="col-6 col-xl-3"><div class="stat-card c3"><div class="num">{{ $counts['applications'] }}</div><div>Total applications</div><i class="bi bi-people"></i></div></div>
    <div class="col-6 col-xl-3"><div class="stat-card c4"><div class="num">{{ $counts['newApplications'] }}</div><div>New applications</div><i class="bi bi-bell"></i></div></div>
    <div class="col-6 col-xl-3"><div class="stat-card c2"><div class="num">{{ $counts['shortlisted'] }}</div><div>Shortlisted candidates</div><i class="bi bi-star"></i></div></div>
</div>

@if($company->isApproved())
<div class="d-flex flex-wrap gap-2 mb-4">
    <a href="{{ route('company.jobs.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Post Requirement</a>
    <a href="{{ route('company.candidates.index') }}" class="btn btn-outline-primary"><i class="bi bi-search me-1"></i> Search Candidates</a>
</div>
@endif

<div class="card">
    <div class="card-body">
        <h3 class="h6">Recent applications</h3>
        <div class="table-responsive">
            <table class="table mb-0">
                <thead><tr><th>Candidate</th><th>Experience</th><th>City</th><th>Job</th><th>Applied</th><th>Status</th></tr></thead>
                <tbody>
                @forelse($recentApplications as $a)
                    <tr>
                        <td><a href="{{ route('company.candidates.show', $a->candidate) }}" class="fw-semibold">{{ $a->candidate->full_name }}</a></td>
                        <td>{{ $a->candidate->experience_type === 'fresher' ? 'Fresher' : $a->candidate->total_experience . ' yrs' }}</td>
                        <td>{{ $a->candidate->city }}</td>
                        <td><a href="{{ route('company.jobs.applications', $a->job) }}">{{ $a->job->job_title }}</a></td>
                        <td class="small text-muted">{{ $a->created_at->diffForHumans() }}</td>
                        <td><span class="badge text-bg-{{ $a->statusColor() }}">{{ $a->statusLabel() }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-muted">No applications yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
