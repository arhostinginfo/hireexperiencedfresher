@extends('layouts.portal')

@section('title', 'Admin Dashboard')
@section('subtitle', 'An overview of activity across the portal.')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3"><a href="{{ route('admin.candidates.index') }}" class="text-decoration-none"><div class="stat-card c1"><div class="num">{{ number_format($stats['candidates']) }}</div><div>Total candidates</div><i class="bi bi-people"></i></div></a></div>
    <div class="col-6 col-xl-3"><a href="{{ route('admin.companies.index') }}" class="text-decoration-none"><div class="stat-card c3"><div class="num">{{ number_format($stats['companies']) }}</div><div>Total companies</div><i class="bi bi-buildings"></i></div></a></div>
    <div class="col-6 col-xl-3"><a href="{{ route('admin.jobs.index', ['status' => 'active']) }}" class="text-decoration-none"><div class="stat-card c2"><div class="num">{{ number_format($stats['activeVacancies']) }}</div><div>Active vacancies <small>({{ $stats['activeJobs'] }} postings)</small></div><i class="bi bi-briefcase"></i></div></a></div>
    <div class="col-6 col-xl-3"><a href="{{ route('admin.applications.index') }}" class="text-decoration-none"><div class="stat-card c4"><div class="num">{{ number_format($stats['applications']) }}</div><div>Applications</div><i class="bi bi-send-check"></i></div></a></div>
</div>

<div class="row g-4">
    <div class="col-xl-5">
        <div class="card h-100"><div class="card-body">
            <div class="d-flex justify-content-between"><h2 class="h6">Companies awaiting approval ({{ $stats['pendingCompanies'] }})</h2>
                <a href="{{ route('admin.companies.index', ['status' => 'pending']) }}" class="small">View all</a></div>
            <ul class="list-group list-group-flush">
                @forelse($pendingCompanies as $c)
                    <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                        <div><a href="{{ route('admin.companies.show', $c) }}" class="fw-semibold">{{ $c->company_name }}</a>
                            <div class="small text-muted">{{ $c->industry?->name }} · {{ $c->city }} · {{ $c->created_at->diffForHumans() }}</div></div>
                        <form method="POST" action="{{ route('admin.companies.approve', $c) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-primary">Approve</button></form>
                    </li>
                @empty
                    <li class="list-group-item px-0 text-muted">No pending approvals.</li>
                @endforelse
            </ul>
        </div></div>
    </div>
    <div class="col-xl-7">
        <div class="card h-100"><div class="card-body">
            <div class="d-flex justify-content-between"><h2 class="h6">Recent applications</h2><a href="{{ route('admin.applications.index') }}" class="small">View all</a></div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>Candidate</th><th>Job</th><th>Company</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse($recentApplications as $a)
                        <tr>
                            <td><a href="{{ route('admin.candidates.show', $a->candidate) }}">{{ $a->candidate->full_name }}</a></td>
                            <td>{{ $a->job->job_title }}</td>
                            <td>{{ $a->job->company->company_name }}</td>
                            <td><span class="badge text-bg-{{ $a->statusColor() }}">{{ $a->statusLabel() }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-muted">No applications yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div></div>
    </div>
</div>
@endsection
