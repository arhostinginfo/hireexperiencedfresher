@extends('layouts.portal')

@section('title', 'Employee Requirements')

@section('subtitle', 'Manage the positions you are hiring for and review applications.')
@section('actions')<a href="{{ route('company.jobs.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Post Requirement</a>@endsection

@section('content')
<div class="card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Job title</th><th>Department</th><th>Experience</th><th>Location</th><th>Vacancies</th><th>Applications</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            @forelse($jobs as $job)
                <tr>
                    <td class="fw-semibold">{{ $job->job_title }}<div class="small text-muted fw-normal">Posted {{ $job->created_at->format('d M Y') }}</div></td>
                    <td>{{ $job->department }}</td>
                    <td>{{ $job->experienceLabel() }}</td>
                    <td>{{ $job->job_location }}</td>
                    <td>{{ $job->vacancies }}</td>
                    <td><a href="{{ route('company.jobs.applications', $job) }}" class="fw-semibold">{{ $job->applications_count }}</a></td>
                    <td><span class="{{ $job->status === 'active' ? 'badge-soft-green' : 'badge-soft-red' }}">{{ ucfirst($job->status) }}</span></td>
                    <td class="text-end text-nowrap">
                        @if($job->status === 'active')<a href="{{ route('jobs.show', $job) }}" target="_blank" class="btn btn-sm btn-light" title="View"><i class="bi bi-eye"></i></a>@endif
                        <a href="{{ route('company.jobs.edit', $job) }}" class="btn btn-sm btn-light" title="Edit"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('company.jobs.destroy', $job) }}" class="d-inline" data-confirm="Delete this requirement and its applications?" data-confirm-button="Delete">@csrf @method('DELETE')
                            <button class="btn btn-sm btn-light text-danger" title="Delete"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-muted py-5">No requirements posted yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $jobs->links() }}</div>
@endsection
