@extends('layouts.portal')

@section('title', 'Job Postings')
@section('subtitle', 'Every employee requirement posted by companies.')

@section('content')
<form method="GET" class="toolbar d-flex flex-wrap gap-2">
    <input name="q" value="{{ request('q') }}" class="form-control" style="max-width:320px" placeholder="Job title, location or company" aria-label="Search">
    <select name="status" class="form-select" style="max-width:160px" aria-label="Status">
        <option value="">All</option>
        <option value="active" @selected(request('status') === 'active')>Active</option>
        <option value="closed" @selected(request('status') === 'closed')>Closed</option>
    </select>
    <button class="btn btn-primary">Filter</button>
</form>
<div class="card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Job title</th><th>Company</th><th>Location</th><th>Experience</th><th>Vacancies</th><th>Applications</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            @forelse($jobs as $job)
                <tr>
                    <td class="fw-semibold">{{ $job->job_title }}<div class="small text-muted fw-normal">{{ $job->department }} · {{ $job->created_at->format('d M Y') }}</div></td>
                    <td><a href="{{ route('admin.companies.show', $job->company) }}">{{ $job->company->company_name }}</a></td>
                    <td>{{ $job->job_location }}</td>
                    <td>{{ $job->experienceLabel() }}</td>
                    <td>{{ $job->vacancies }}</td>
                    <td><a href="{{ route('admin.applications.index', ['q' => $job->job_title]) }}">{{ $job->applications_count }}</a></td>
                    <td><span class="{{ $job->status === 'active' ? 'badge-soft-green' : 'badge-soft-red' }}">{{ ucfirst($job->status) }}</span></td>
                    <td class="text-end text-nowrap">
                        <form method="POST" action="{{ route('admin.jobs.status', $job) }}" class="d-inline">@csrf @method('PATCH')
                            <button class="btn btn-sm btn-light" title="{{ $job->status === 'active' ? 'Close' : 'Activate' }}"><i class="bi {{ $job->status === 'active' ? 'bi-pause-circle' : 'bi-play-circle' }}"></i></button></form>
                        <a href="{{ route('admin.jobs.edit', $job) }}" class="btn btn-sm btn-light" title="Edit"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('admin.jobs.destroy', $job) }}" class="d-inline" data-confirm="Delete this job posting and its applications?" data-confirm-button="Delete">@csrf @method('DELETE')
                            <button class="btn btn-sm btn-light text-danger" title="Delete"><i class="bi bi-trash"></i></button></form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-muted py-5">No job postings found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $jobs->links() }}</div>
@endsection
