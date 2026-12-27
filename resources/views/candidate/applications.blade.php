@extends('layouts.portal')

@section('title', 'My Applications')
@section('subtitle', 'Track the status of every job you have applied for.')

@section('content')
<div class="card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Job</th><th>Company</th><th>Location</th><th>Applied on</th><th>Last update</th><th>Status</th></tr></thead>
            <tbody>
            @forelse($applications as $a)
                <tr>
                    <td><a href="{{ route('jobs.show', $a->job) }}" class="fw-semibold">{{ $a->job->job_title }}</a></td>
                    <td><a href="{{ route('companies.show', $a->job->company) }}">{{ $a->job->company->company_name }}</a></td>
                    <td>{{ $a->job->job_location }}</td>
                    <td class="small text-muted">{{ $a->created_at->format('d M Y') }}</td>
                    <td class="small text-muted">{{ $a->updated_at->diffForHumans() }}</td>
                    <td><span class="badge text-bg-{{ $a->statusColor() }}">{{ $a->statusLabel() }}</span></td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-5">No applications yet. <a href="{{ route('jobs.index') }}">Find jobs</a></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $applications->links() }}</div>
@endsection
